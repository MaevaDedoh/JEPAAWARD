<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#24150d">
  <meta name="description" content="Candidature officielle aux JEPA Awards 2027.">
  <title>JEPA Awards 2027 | Candidature</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <main class="site-wrap">
    <header class="hero">
      <img class="official-poster" src="assets\AAGFLua4Ymc_1792253830302.png">
      <div class="hero-copy">
        <p class="eyebrow">11e édition · 19 janvier 2027</p>
        <h1>JEPA <span>AWARDS</span></h1>
        <p class="theme">DE L’HÉRITAGE À L’ÉCRAN</p>
        <p class="hero-description">La production audiovisuelle au service de la transmission de la culture ivoirienne
        </p>
        <p class="venue">Amphithéâtre ABL · ISTC Polytechnique</p>
      </div>
    </header>

    <section class="welcome panel">
      <style>
        /* =========================================
   SECTION COMMENT FAIRE ?
========================================= */

        .how-to-section {
          background: linear-gradient(145deg, #fffaf5, #fff3e8);
          border: 1px solid rgba(160, 105, 65, 0.15);
          border-radius: 18px;
          padding: 30px;
          margin-bottom: 28px;
          margin-top: 30px;
        }

        .how-to-section .section-title {
          margin-bottom: 22px;
        }

        .how-to-section .section-title h3 {
          color: #75452d;
          font-size: 1.5rem;
          margin-bottom: 6px;
        }

        .how-to-section .section-title p {
          color: #92745f;
        }

        /* Texte introductif */

        .how-to-section>p {
          color: #655044;
          line-height: 1.8;
          font-size: 0.95rem;
          margin-bottom: 22px;
        }

        /* Grille des catégories */

        .category-guidelines {
          display: grid;
          grid-template-columns: repeat(2, minmax(0, 1fr));
          gap: 16px;
          margin: 24px 0;
        }

        /* Cartes individuelles */

        .category-guideline {
          background: #ffffff;
          border: 1px solid #ead8c9;
          border-radius: 14px;
          padding: 20px;
          transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .category-guideline:hover {
          transform: translateY(-4px);
          box-shadow: 0 8px 22px rgba(85, 48, 25, 0.09);
        }

        .category-guideline h4 {
          color: #8b5132;
          font-size: 1.05rem;
          margin: 0 0 12px;
        }

        .category-guideline ul {
          padding-left: 20px;
          margin: 0;
        }

        .category-guideline li {
          color: #655044;
          font-size: 0.9rem;
          line-height: 1.8;
          margin-bottom: 5px;
        }

        /* Note importante */

        .how-to-section .required-info {
          background: #f7e8d9;
          border-left: 4px solid #a9683f;
          border-radius: 8px;
          padding: 15px 18px;
          color: #704b35;
          font-size: 0.9rem;
          line-height: 1.7;
          margin-top: 24px;
        }

        /* Rappel dynamique des catégories */

        .category-requirements {
          display: block;
          background: #fff8ef;
          border-left: 3px solid #a9683f;
          padding: 12px 15px;
          border-radius: 7px;
          margin-top: 10px;
          color: #80583d;
          line-height: 1.6;
        }

        /* Adaptation mobile */

        @media (max-width: 650px) {
          .how-to-section {
            padding: 20px 16px;
          }

          .category-guidelines {
            grid-template-columns: 1fr;
            gap: 12px;
          }

          .category-guideline {
            padding: 17px;
          }

          .how-to-section .section-title h3 {
            font-size: 1.3rem;
          }
        }
      </style>
      <span class="overline">Appel à candidatures</span>
      <h2>Votre talent mérite d’être vu.</h2>
      <p>Remplissez les informations ci-dessous pour soumettre votre projet aux JEPA Awards 2027. Vérifiez vos réponses
        avant validation.</p>
      <p class="required-info"><b>*</b> Champs obligatoires</p>
    </section>
    <section class="form-section how-to-section">
      <div class="section-title">
        <span class="number"></span>
        <div>
          <h3>Comment faire ?</h3>
          <p>Les consignes à suivre pour soumettre votre candidature.</p>
        </div>
      </div>
      <p>Pour participer aux JEPA Awards 2027, choisissez l’une des quatre catégories de compétition proposées dans le
        formulaire. Selon votre choix, préparez les éléments demandés et déposez-les dans un dossier sur SwissTransfer.
        Vous devrez ensuite renseigner le lien de téléchargement dans la rubrique prévue à cet effet.</p>

      <div class="category-guidelines">
        <div class="category-guideline">
          <h4>📸 Photographie</h4>
          <ul>
            <li>Les photographies réalisées ;</li>
            <li>Le making-of.</li>
          </ul>
        </div>
        <div class="category-guideline">
          <h4>🎬 Court-métrage</h4>
          <ul>
            <li>Le teaser ;</li>
            <li>Le film ;</li>
            <li>Le making-of du court-métrage.</li>
          </ul>
        </div>
        <div class="category-guideline">
          <h4>📝 Pitch</h4>
          <ul>
            <li>Le pitch sous forme de texte.</li>
          </ul>
        </div>
        <div class="category-guideline">
          <h4>🎧 Radio</h4>
          <ul>
            <li>L’élément audio ;</li>
            <li>Sa traduction en français sous forme de texte.</li>
          </ul>
        </div>
      </div>
      <p class="required-info"><b>Important :</b> une photo d’identité doit également accompagner chaque candidature.
        Vérifiez que votre dossier SwissTransfer contient tous les éléments exigés pour la catégorie choisie.</p>
    </section>

    <form class="application-form panel" action="traitement.php" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

      <section class="form-section">
        <div class="section-title"><span class="number">01</span>
          <div>
            <h3>Identification</h3>
            <p>Présentez le candidat ou le groupe.</p>
          </div>
        </div>

        <fieldset>
          <legend>Type de candidature <b>*</b></legend>
          <div class="type-options">
            <label class="type-option"><input type="radio" name="type" value="solo" checked><span><strong>Projet
                  solo</strong><small>Candidature individuelle</small></span></label>
            <label class="type-option"><input type="radio" name="type" value="groupe"><span><strong>Projet de
                  groupe</strong><small>Candidature collective</small></span></label>
          </div>
        </fieldset>

        <div id="solo-fields" class="field-grid">
          <div class="field"><label for="nom">Nom <b>*</b></label><input id="nom" name="nom" type="text" maxlength="100"
              autocomplete="family-name" placeholder="Votre nom" required></div>
          <div class="field"><label for="prenom">Prénom(s) <b>*</b></label><input id="prenom" name="prenom" type="text"
              maxlength="150" autocomplete="given-name" placeholder="Vos prénoms" required></div>
        </div>

        <div id="group-fields" class="field" hidden>
          <label for="nom_groupe">Nom du groupe <b>*</b></label>
          <input id="nom_groupe" name="nom_groupe" type="text" maxlength="150" placeholder="Nom de votre groupe"
            disabled>
        </div>

        <div class="field">
          <label for="niveau">Niveau d’étude <b>*</b></label>
          <select id="niveau" name="niveau" required>
            <option value="">Sélectionnez votre niveau</option>
            <option>Licence 1</option>
            <option>Licence 2</option>
            <option>Licence 3</option>
            <option>Master</option>
            <option>Autre</option>
          </select>
        </div>

        <div class="field">
          <label for="telephone">Numéro de téléphone <b>*</b></label>
          <input id="telephone" name="telephone" type="tel" maxlength="30" autocomplete="tel"
            placeholder="+225 XX XX XX XX XX" required>
        </div>
      </section>

      <section class="form-section">
        <div class="section-title"><span class="number">02</span>
          <div>
            <h3>Le projet</h3>
            <p>Faites découvrir votre réalisation.</p>
          </div>
        </div>
        <div class="field">
          <label for="categorie">Catégorie <b>*</b></label>
          <select id="categorie" name="categorie" required>
            <option value="">Choisissez une catégorie</option>
            <option>Photographie</option>
            <option>Court métrage</option>
            <option>Pitch</option>
            <option>Radio</option>
          </select>
        </div>
        <div class="field"><label for="titre">Titre du projet <b>*</b></label><input id="titre" name="titre" type="text"
            maxlength="180" placeholder="Titre de votre projet" required></div>
        <div class="field">
          <label for="presentation">Présentation brève du projet <b>*</b></label>
          <textarea id="presentation" name="presentation" rows="5" maxlength="3000"
            placeholder="Présentez le concept, le sujet et l’intention de votre projet…" required></textarea>
          <small class="hint">Maximum 3 000 caractères.</small>
        </div>
      </section>

      <section class="form-section">
        <div class="section-title"><span class="number">03</span>
          <div>
            <h3>Motivation</h3>
            <p>Expliquez votre envie de participer.</p>
          </div>
        </div>
        <div class="field">
          <label for="motivation">Pourquoi souhaitez-vous participer aux JEPA Awards ? <b>*</b></label>
          <textarea id="motivation" name="motivation" rows="5" maxlength="3000"
            placeholder="Parlez-nous de votre motivation…" required></textarea>
          <small class="hint">Maximum 3 000 caractères.</small>
        </div>
      </section>

      <section class="form-section">
        <div class="section-title"><span class="number">04</span>
          <div>
            <h3>Engagement</h3>
            <p>Confirmez votre participation.</p>
          </div>
        </div>
        <label class="agreement">
          <input type="checkbox" name="engagement" value="oui" required>
          <span>Je certifie que les informations fournies sont exactes et je m’engage à respecter les conditions de
            participation aux JEPA Awards 2027.</span>
        </label>
      </section>

      <section class="form-section">
        <div class="section-title"><span class="number">05</span>
          <div>
            <h3>Pièces complémentaires</h3>
            <p>Ajoutez votre photo et le dossier de production.</p>
          </div>
        </div>

        <div class="field">
          <label for="photo_identite">Photo d’identité <b>*</b></label>
          <input class="file-input" id="photo_identite" name="photo_identite" type="file"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
          <small class="hint">Photo récente, nette et reconnaissable. Formats acceptés : JPG, PNG ou WEBP. Taille
            maximale : 5 Mo.</small>
        </div>

        <div class="transfer-info">
          <h4>Dossier de production – SwissTransfer</h4>
          <p>Déposez vos fichiers sur <strong>SwissTransfer</strong>, puis copiez le lien de téléchargement dans le
            champ ci-dessous.</p>
          <p><strong>Le dossier doit contenir, selon la catégorie présentée :</strong></p>
          <ul>
            <li>Les photos et le making-of <strong>(catégorie Photographie)</strong> ;</li>
            <li>Le teaser ;</li>
            <li>Le film ;</li>
            <li>Le making-of <strong>(catégorie Court métrage)</strong> ;</li>
            <li>Le pitch sous forme de texte <strong>(catégorie Pitch)</strong> ;</li>
            <li>L’élément audio accompagné de sa traduction française en texte <strong>(catégorie Radio)</strong>.</li>
          </ul>
          <div class="field">
            <label for="lien_swisstransfer">Lien SwissTransfer <b>*</b></label>
            <input id="lien_swisstransfer" name="lien_swisstransfer" type="url" maxlength="1000"
              placeholder="https://www.swisstransfer.com/..." required>
            <small class="hint">Vérifiez que le lien est accessible et que les fichiers correspondant à votre catégorie
              y sont présents.</small>
          </div>
        </div>
      </section>

      <button class="submit-button" type="submit">Valider ma candidature <span aria-hidden="true">↗</span></button>
      <p class="form-note">Un récapitulatif de votre candidature s’affichera après validation, avec une option de
        téléchargement PDF.</p>
    </form>

    <footer class="footer">
      <div class="reel-mark" aria-hidden="true">◉</div>
      <strong>JEPA AWARDS · 11e ÉDITION</strong>
      <span>De l’héritage à l’écran</span>
      <small>19 janvier 2027 · ISTC Polytechnique</small>
    </footer>
  </main>

  <script>
    (() => {
      const radios = document.querySelectorAll('input[name="type"]');
      const solo = document.getElementById('solo-fields');
      const group = document.getElementById('group-fields');
      const soloInputs = solo.querySelectorAll('input');
      const groupInput = document.getElementById('nom_groupe');

      function updateType() {
        const isGroup = document.querySelector('input[name="type"]:checked').value === 'groupe';
        solo.hidden = isGroup;
        group.hidden = !isGroup;
        soloInputs.forEach(input => {
          input.disabled = isGroup;
          input.required = !isGroup;
        });
        groupInput.disabled = !isGroup;
        groupInput.required = isGroup;
      }
      radios.forEach(radio => radio.addEventListener('change', updateType));
      updateType();
    })();
  </script>
</body>

</html>