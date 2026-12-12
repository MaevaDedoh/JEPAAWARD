<?php
session_start();

/* =========================================
   FONCTIONS DE SÉCURITÉ
========================================= */

function h(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function fail(string $message, int $status = 400): void
{
    http_response_code($status);

    echo '<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Erreur - JEPA Awards 2027</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <main class="site-wrap">
            <section class="panel">
                <h2>Impossible de valider la candidature</h2>
                <p>' . h($message) . '</p>
                <p><a href="index.php">Retour au formulaire</a></p>
            </section>
        </main>
    </body>
    </html>';

    exit;
}

function postv(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

/* =========================================
   1. VÉRIFICATION DE LA REQUÊTE
========================================= */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fail('Veuillez utiliser le formulaire de candidature.', 405);
}

/* Vérification CSRF */

if (
    !isset($_SESSION['csrf_token']) ||
    !is_string($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], postv('csrf_token'))
) {
    fail(
        'La session du formulaire a expiré. Rechargez la page et réessayez.',
        403
    );
}

/* =========================================
   2. VALIDATION DU TYPE DE CANDIDATURE
========================================= */

$type = postv('type');

if (!in_array($type, ['solo', 'groupe'], true)) {
    fail('Le type de candidature est invalide.');
}

/* =========================================
   3. VALIDATION DES CHAMPS OBLIGATOIRES
========================================= */

$requiredFields = [
    'niveau',
    'telephone',
    'categorie',
    'titre',
    'presentation',
    'motivation',
    'lien_swisstransfer'
];

foreach ($requiredFields as $field) {
    if (postv($field) === '') {
        fail('Veuillez remplir tous les champs obligatoires.');
    }
}

/* Engagement */

if (postv('engagement') !== 'oui') {
    fail('Vous devez accepter l’engagement.');
}

/* =========================================
   4. IDENTIFICATION
========================================= */

$identity = [];

if ($type === 'solo') {

    $nom = postv('nom');
    $prenom = postv('prenom');

    if ($nom === '' || $prenom === '') {
        fail('Veuillez renseigner votre nom et vos prénoms.');
    }

    if (strlen($nom) > 100 || strlen($prenom) > 150) {
        fail('Le nom ou les prénoms sont trop longs.');
    }

    $identity = [
        'Nom' => $nom,
        'Prénom(s)' => $prenom
    ];

} else {

    $nomGroupe = postv('nom_groupe');

    if ($nomGroupe === '') {
        fail('Veuillez renseigner le nom du groupe.');
    }

    if (strlen($nomGroupe) > 150) {
        fail('Le nom du groupe est trop long.');
    }

    $identity = [
        'Nom du groupe' => $nomGroupe
    ];
}

/* =========================================
   5. VALIDATION DU NIVEAU ET CATÉGORIE
========================================= */

$allowedLevels = [
    'Licence 1',
    'Licence 2',
    'Licence 3',
    'Master',
    'Autre'
];

/* Les quatre catégories de l'INDEX */

$allowedCategories = [
    'Photographie',
    'Court métrage',
    'Pitch',
    'Radio'
];

$niveau = postv('niveau');
$categorie = postv('categorie');

if (!in_array($niveau, $allowedLevels, true)) {
    fail('Le niveau sélectionné est invalide.');
}

if (!in_array($categorie, $allowedCategories, true)) {
    fail('La catégorie sélectionnée est invalide.');
}

/* =========================================
   6. VALIDATION DES INFORMATIONS DU PROJET
========================================= */

$titre = postv('titre');
$presentation = postv('presentation');
$motivation = postv('motivation');
$telephone = postv('telephone');

if (strlen($titre) > 180) {
    fail('Le titre du projet est trop long.');
}

if (strlen($presentation) > 3000) {
    fail('La présentation dépasse 3 000 caractères.');
}

if (strlen($motivation) > 3000) {
    fail('La motivation dépasse 3 000 caractères.');
}

if (strlen($telephone) > 30) {
    fail('Le numéro de téléphone est trop long.');
}

/* =========================================
   7. VALIDATION SWISSTRANSFER
========================================= */

$link = filter_var(
    postv('lien_swisstransfer'),
    FILTER_VALIDATE_URL
);

if (!$link) {
    fail('Le lien SwissTransfer n’est pas une URL valide.');
}

$scheme = strtolower((string) parse_url($link, PHP_URL_SCHEME));
$host = strtolower((string) parse_url($link, PHP_URL_HOST));

if ($scheme !== 'https') {
    fail('Le lien doit commencer par https://.');
}

if (!preg_match('/(^|\.)swisstransfer\.com$/i', $host)) {
    fail('Veuillez fournir un lien provenant de SwissTransfer.');
}

/* =========================================
   8. VÉRIFICATION DE LA PHOTO D'IDENTITÉ
========================================= */

if (
    !isset($_FILES['photo_identite']) ||
    !is_array($_FILES['photo_identite'])
) {
    fail('Veuillez joindre votre photo d’identité.');
}

$photo = $_FILES['photo_identite'];

if ($photo['error'] !== UPLOAD_ERR_OK) {

    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE => 'La photo dépasse la limite autorisée par PHP.',
        UPLOAD_ERR_FORM_SIZE => 'La photo est trop volumineuse.',
        UPLOAD_ERR_PARTIAL => 'Le téléchargement de la photo est incomplet.',
        UPLOAD_ERR_NO_FILE => 'Aucune photo n’a été sélectionnée.',
        UPLOAD_ERR_NO_TMP_DIR => 'Le dossier temporaire est indisponible.',
        UPLOAD_ERR_CANT_WRITE => 'Impossible d’écrire le fichier sur le serveur.',
        UPLOAD_ERR_EXTENSION => 'Une extension PHP a interrompu le téléchargement.'
    ];

    fail(
        $uploadErrors[$photo['error']] ??
        'Une erreur est survenue pendant le téléchargement de la photo.'
    );
}

if (
    empty($photo['tmp_name']) ||
    !is_uploaded_file($photo['tmp_name'])
) {
    fail('Le fichier transmis n’est pas un téléchargement valide.');
}

/* Taille maximale : 5 Mo */

$maxBytes = 5 * 1024 * 1024;

if (
    $photo['size'] <= 0 ||
    $photo['size'] > $maxBytes
) {
    fail('La photo doit peser 5 Mo maximum.');
}

/* Vérification du MIME réel */

if (!class_exists('finfo')) {
    fail('L’extension PHP Fileinfo est nécessaire.', 500);
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($photo['tmp_name']);

$allowedMimes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];

if (!isset($allowedMimes[$mime])) {
    fail('Format non accepté. Utilisez JPG, PNG ou WEBP.');
}

/* Vérification de l'image */

$imageInfo = @getimagesize($photo['tmp_name']);

if (
    $imageInfo === false ||
    $imageInfo['mime'] !== $mime
) {
    fail('Le fichier envoyé ne semble pas être une image valide.');
}

/* =========================================
   9. ENREGISTREMENT DE LA PHOTO
========================================= */

$uploadDir = __DIR__ . '/uploads';

if (
    !is_dir($uploadDir) &&
    !mkdir($uploadDir, 0750, true)
) {
    fail('Impossible de créer le dossier des photos.', 500);
}

if (!is_writable($uploadDir)) {
    fail('Le dossier des photos n’est pas accessible en écriture.', 500);
}

$photoFilename = bin2hex(random_bytes(20)) .
    '.' . $allowedMimes[$mime];

$photoPath = $uploadDir . '/' . $photoFilename;

if (!move_uploaded_file($photo['tmp_name'], $photoPath)) {
    fail('La photo n’a pas pu être enregistrée.', 500);
}

/* =========================================
   10. CRÉATION DE LA CANDIDATURE
========================================= */

try {

    $reference = 'JEPA-2027-' .
        strtoupper(bin2hex(random_bytes(4)));

    $_SESSION['jepa_candidature'] = [
        'reference' => $reference,
        'type' => $type,
        'identite' => $identity,
        'niveau' => $niveau,
        'telephone' => $telephone,
        'categorie' => $categorie,
        'titre' => $titre,
        'presentation' => $presentation,
        'motivation' => $motivation,
        'lien_swisstransfer' => $link,
        'photo_filename' => $photoFilename,
        'photo_mime' => $mime,
        'date' => date('d/m/Y H:i')
    ];

} catch (Throwable $e) {

    if (is_file($photoPath)) {
        unlink($photoPath);
    }

    fail('Une erreur est survenue lors de la création de la candidature.', 500);
}

/* =========================================
   11. AFFICHAGE DU RÉCAPITULATIF
========================================= */

$c = $_SESSION['jepa_candidature'];

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#24150d">

    <title>Récapitulatif | JEPA Awards 2027</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .summary p {
            color: #594330;
            font-size: 13px;
            line-height: 1.65;
            overflow-wrap: anywhere;
            margin: 9px 0;
        }

        .summary h2 {
            color: #382112;
            font: 700 24px 'Playfair Display', Georgia, serif;
        }

        .summary h3 {
            margin: 23px 0 9px;
            padding-bottom: 7px;
            border-bottom: 1px solid #e7d3b9;
            color: #96551f;
            font: 700 16px 'Playfair Display', Georgia, serif;
        }

        .summary strong {
            color: #71431f;
        }

        .reference {
            display: inline-block;
            padding: 8px 10px;
            border-radius: 8px;
            background: #f7e5ca;
            color: #704016;
            font-size: 11px;
            font-weight: 700;
        }

        .identity-photo {
            display: block;
            width: 125px;
            height: 155px;
            object-fit: cover;
            border: 3px solid #ef9634;
            border-radius: 9px;
            margin: 12px 0;
        }

        .download-link {
            display: block;
            margin-top: 23px;
            padding: 16px;
            border-radius: 12px;
            background: linear-gradient(100deg, #d77b25, #f2a33f);
            color: #24150d;
            text-align: center;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .return-link {
            display: block;
            margin-top: 15px;
            color: #f4c184;
            text-align: center;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <main class="site-wrap">

        <header class="hero">
            <div class="hero-copy">

                <p class="eyebrow">11e édition · 19 janvier 2027</p>

                <h1>JEPA <span>AWARDS</span></h1>

                <p class="theme">DE L’HÉRITAGE À L’ÉCRAN</p>

                <p class="hero-description">
                    Récapitulatif de candidature
                </p>

            </div>
        </header>

        <section class="panel summary">

            <span class="overline">
                Candidature enregistrée pour cette session
            </span>

            <h2>Merci pour votre participation !</h2>

            <p>
                Vérifiez les informations ci-dessous.
                Vous pourrez télécharger cette fiche au format PDF.
            </p>

            <p>
                <span class="reference">
                    Référence : <?= h($c['reference']) ?>
                </span>
            </p>

            <h3>01. Identification</h3>

            <img class="identity-photo" src="photo_session.php" alt="Photo d’identité du candidat">

            <?php foreach ($c['identite'] as $label => $value): ?>

                <p>
                    <strong><?= h($label) ?> :</strong>
                    <?= h($value) ?>
                </p>

            <?php endforeach; ?>

            <p>
                <strong>Type de candidature :</strong>
                <?= $c['type'] === 'solo' ? 'Projet solo' : 'Projet de groupe' ?>
            </p>

            <p>
                <strong>Niveau :</strong>
                <?= h($c['niveau']) ?>
            </p>

            <p>
                <strong>Numéro de téléphone :</strong>
                <?= h($c['telephone']) ?>
            </p>

            <h3>02. Informations sur le projet</h3>

            <p>
                <strong>Catégorie :</strong>
                <?= h($c['categorie']) ?>
            </p>

            <p>
                <strong>Titre du projet :</strong>
                <?= h($c['titre']) ?>
            </p>

            <p>
                <strong>Présentation :</strong><br>
                <?= nl2br(h($c['presentation'])) ?>
            </p>

            <h3>03. Motivation</h3>

            <p><?= nl2br(h($c['motivation'])) ?></p>

            <h3>04. Engagement</h3>

            <p>Engagement accepté.</p>

            <h3>05. Pièces complémentaires</h3>

            <p>
                <strong>Lien SwissTransfer :</strong><br>

                <a href="<?= h($c['lien_swisstransfer']) ?>" target="_blank" rel="noopener noreferrer">
                    <?= h($c['lien_swisstransfer']) ?>
                </a>
            </p>

            <p>Photo d’identité jointe.</p>

            <a class="download-link" href="telecharger.php">
                Télécharger ma fiche PDF ↓
            </a>

        </section>

        <a class="return-link" href="index.php">
            ← Retour au formulaire
        </a>

    </main>

</body>

</html>