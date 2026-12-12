<?php

session_start();

require_once __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

/* =========================================
   2. VÉRIFICATION DE LA CANDIDATURE
========================================= */

if (
    empty($_SESSION['jepa_candidature']) ||
    !is_array($_SESSION['jepa_candidature'])
) {
    http_response_code(404);
    exit('Aucune candidature disponible. Veuillez remplir le formulaire.');
}

$c = $_SESSION['jepa_candidature'];

/* Vérification des informations nécessaires */

$requiredKeys = [
    'reference',
    'type',
    'identite',
    'niveau',
    'telephone',
    'categorie',
    'titre',
    'presentation',
    'motivation',
    'lien_swisstransfer',
    'photo_filename',
    'photo_mime',
    'date'
];

foreach ($requiredKeys as $key) {
    if (!isset($c[$key])) {
        http_response_code(400);
        exit('Les informations de la candidature sont incomplètes.');
    }
}

/* Vérification de l'identité */

if (!is_array($c['identite']) || empty($c['identite'])) {
    http_response_code(400);
    exit('Les informations d’identité sont invalides.');
}

/* Vérification du type */

if (!in_array($c['type'], ['solo', 'groupe'], true)) {
    http_response_code(400);
    exit('Le type de candidature est invalide.');
}

/* =========================================
   3. FONCTION DE SÉCURISATION HTML
========================================= */

function pdfh(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/* =========================================
   4. VÉRIFICATION DE LA PHOTO
========================================= */

$photoFilename = basename((string) $c['photo_filename']);

if (
    $photoFilename === '' ||
    $photoFilename !== $c['photo_filename']
) {
    http_response_code(400);
    exit('Le nom du fichier photo est invalide.');
}

$photoPath = __DIR__ . '/uploads/' . $photoFilename;

if (!is_file($photoPath) || !is_readable($photoPath)) {
    http_response_code(404);
    exit('La photo d’identité n’est plus disponible.');
}

/* Vérification du MIME réel */

if (!class_exists('finfo')) {
    http_response_code(500);
    exit('L’extension PHP Fileinfo est indisponible.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);

$photoMime = $finfo->file($photoPath);

$allowedMimes = [
    'image/jpeg',
    'image/png',
    'image/webp'
];

if (!in_array($photoMime, $allowedMimes, true)) {
    http_response_code(400);
    exit('Le format de la photo est invalide.');
}

/* Vérification de l'image */

$imageInfo = @getimagesize($photoPath);

if (
    $imageInfo === false ||
    $imageInfo['mime'] !== $photoMime
) {
    http_response_code(400);
    exit('Le fichier photo est invalide.');
}

/* Lecture de la photo */

$imageContent = file_get_contents($photoPath);

if ($imageContent === false) {
    http_response_code(500);
    exit('Impossible de lire la photo d’identité.');
}

/* Encodage Base64 pour Dompdf */

$photoData = base64_encode($imageContent);

$photoSrc = 'data:' . $photoMime . ';base64,' . $photoData;

/* =========================================
   5. PRÉPARATION DE L'IDENTITÉ
========================================= */

$identity = '';

foreach ($c['identite'] as $label => $value) {

    if (!is_string($label) || !is_string($value)) {
        http_response_code(400);
        exit('Les informations d’identité sont invalides.');
    }

    $identity .= '
        <p>
            <strong>' . pdfh($label) . ' :</strong>
            ' . pdfh($value) . '
        </p>
    ';
}

/* =========================================
   6. VÉRIFICATION DES CATÉGORIES
========================================= */

$allowedCategories = [
    'Photographie',
    'Court métrage',
    'Pitch',
    'Radio'
];

if (!in_array($c['categorie'], $allowedCategories, true)) {
    http_response_code(400);
    exit('La catégorie de candidature est invalide.');
}

/* =========================================
   7. CONFIGURATION DOMPDF
========================================= */

$options = new Options();

$options->set('isRemoteEnabled', false);
$options->set('isPhpEnabled', false);
$options->set('defaultFont', 'DejaVu Sans');

$pdf = new Dompdf($options);

$pdf->setPaper('A4', 'portrait');

/* =========================================
   8. CONSTRUCTION DU DOCUMENT PDF
========================================= */

$html = '<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<style>

@page {
    margin: 32px 38px;
}

body {
    font-family: DejaVu Sans, sans-serif;
    color: #2b1a10;
    font-size: 10px;
    line-height: 1.55;
}

.header {
    padding: 18px 12px;
    text-align: center;
    background: #2b1a10;
    color: #fff3e1;
    border-bottom: 5px solid #ef9634;
}

.kicker {
    color: #ffb24d;
    font-size: 8px;
    letter-spacing: 2px;
}

h1 {
    margin: 7px 0 3px;
    color: #ef9634;
    font-size: 25px;
}

h2 {
    margin: 0;
    color: #fff3e1;
    font-size: 13px;
    letter-spacing: 2px;
}

.subtitle {
    margin-top: 9px;
    color: #f3d9b9;
    font-size: 8px;
}

.reference {
    margin: 15px 0;
    padding: 8px 10px;
    background: #f7e5ca;
    color: #6c3b17;
    font-weight: bold;
}

h3 {
    margin: 17px 0 7px;
    padding-bottom: 5px;
    border-bottom: 1px solid #dba05e;
    color: #8d4b17;
    font-size: 12px;
    page-break-after: avoid;
}

p {
    margin: 6px 0;
    overflow-wrap: anywhere;
}

strong {
    color: #71431f;
}

.photo {
    float: right;
    width: 95px;
    height: 118px;
    border: 2px solid #ef9634;
    margin: 0 0 10px 15px;
}

.clear {
    clear: both;
}

a {
    color: #8d4b17;
    overflow-wrap: anywhere;
}

.footer {
    margin-top: 22px;
    padding-top: 8px;
    border-top: 1px solid #dba05e;
    color: #8e7765;
    font-size: 8px;
    text-align: center;
}

</style>

</head>

<body>

<div class="header">

    <div class="kicker">
        11e ÉDITION · 2027
    </div>

    <h1>JEPA AWARDS</h1>

    <h2>DE L’HÉRITAGE À L’ÉCRAN</h2>

    <div class="subtitle">
        Journée de l’étudiant en production audiovisuelle
        · 19 janvier 2027
    </div>

</div>

<div class="reference">
    RÉFÉRENCE : ' . pdfh((string) $c['reference']) . '
</div>

<img
    class="photo"
    src="' . $photoSrc . '"
    alt="Photo d’identité"
>

<h3>01. IDENTIFICATION</h3>

' . $identity . '

<p>
    <strong>Type de candidature :</strong>
    ' . ($c['type'] === 'solo' ? 'Projet solo' : 'Projet de groupe') . '
</p>

<p>
    <strong>Niveau d’étude :</strong>
    ' . pdfh((string) $c['niveau']) . '
</p>

<p>
    <strong>Numéro de téléphone :</strong>
    ' . pdfh((string) $c['telephone']) . '
</p>

<div class="clear"></div>

<h3>02. INFORMATIONS SUR LE PROJET</h3>

<p>
    <strong>Catégorie :</strong>
    ' . pdfh((string) $c['categorie']) . '
</p>

<p>
    <strong>Titre du projet :</strong>
    ' . pdfh((string) $c['titre']) . '
</p>

<p>
    <strong>Présentation :</strong><br>
    ' . nl2br(pdfh((string) $c['presentation'])) . '
</p>

<h3>03. MOTIVATION</h3>

<p>
    ' . nl2br(pdfh((string) $c['motivation'])) . '
</p>

<h3>04. ENGAGEMENT</h3>

<p>
    Le candidat certifie l’exactitude des informations fournies
    et s’engage à respecter les conditions de participation
    aux JEPA Awards 2027.
</p>

<h3>05. PIÈCES COMPLÉMENTAIRES</h3>

<p>
    <strong>Lien SwissTransfer :</strong><br>
    <a href="' . pdfh((string) $c['lien_swisstransfer']) . '">
        ' . pdfh((string) $c['lien_swisstransfer']) . '
    </a>
</p>

<p>
    Le dossier SwissTransfer doit contenir les éléments
    correspondant à la catégorie présentée :
</p>

<p>
    <strong>Photographie :</strong>
    Photos réalisées et making-of.
</p>

<p>
    <strong>Court métrage :</strong>
    Teaser, film et making-of.
</p>

<p>
    <strong>Pitch :</strong>
    Pitch sous forme de texte.
</p>

<p>
    <strong>Radio :</strong>
    Élément audio et traduction française sous forme de texte.
</p>

<p>
    <strong>Date de candidature :</strong>
    ' . pdfh((string) $c['date']) . '
</p>

<div class="footer">

    JEPA AWARDS 2027 · Amphithéâtre ABL · ISTC Polytechnique

    <br>

    Document récapitulatif de candidature

</div>

</body>
</html>';

/* =========================================
   9. GÉNÉRATION DU PDF
========================================= */

try {

    $pdf->loadHtml($html, 'UTF-8');

    $pdf->render();

    $filename = 'Fiche_' .
        preg_replace(
            '/[^A-Za-z0-9_-]/',
            '_',
            (string) $c['reference']
        ) .
        '.pdf';

    /* Nettoyage des sorties éventuelles */

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    $pdf->stream(
        $filename,
        ['Attachment' => true]
    );

    exit;

} catch (Throwable $e) {

    error_log('Erreur Dompdf : ' . $e->getMessage());

    http_response_code(500);

    exit(
        'Une erreur est survenue lors de la génération du PDF. Réessayez.'
    );
}
