JEPA AWARDS 2027 — SITE MOBILE-FIRST AVEC PHOTO ET SWISSTRANSFER

FICHIERS
- index.php : formulaire responsive (solo ou groupe), photo d'identité et lien SwissTransfer.
- style.css : charte graphique brun, orange et crème.
- traitement.php : validation des champs, contrôle de la photo et affichage du récapitulatif.
- photo_session.php : affichage contrôlé de la photo pendant la session.
- telecharger.php : génération de la fiche PDF A4 avec photo et lien SwissTransfer.
- assets/affiche-jepa-2027.png : affiche officielle.
- uploads/.htaccess : bloque l'accès web direct au dossier de photos.
- composer.json : dépendance Dompdf.

INSTALLATION
1. Installer PHP 8.1+ et Composer. XAMPP peut servir pour tester en local.
2. Placer le dossier JEPA_AWARDS_2027_COMPLET dans le répertoire web (par exemple htdocs).
3. Vérifier que PHP autorise les téléversements : file_uploads=On et upload_max_filesize=8M (ou plus).
   Vérifier aussi post_max_size=10M et que le dossier uploads est accessible en écriture par PHP.
4. Ouvrir un terminal dans ce dossier et exécuter : composer install
5. Démarrer Apache puis ouvrir : http://localhost/JEPA_AWARDS_2027_COMPLET/

FONCTIONNEMENT
- Formulaire conçu d'abord pour les téléphones et adapté aux écrans plus larges.
- Le candidat choisit solo ou groupe.
- La photo d'identité est obligatoire (JPG, PNG ou WEBP, 5 Mo maximum).
- Le lien doit être une URL HTTPS de SwissTransfer.
- Le PDF A4 contient les informations, la photo d'identité et le lien SwissTransfer.

IMPORTANT AVANT MISE EN LIGNE
- Cette version utilise une session PHP : elle affiche le récapitulatif et permet le PDF pendant la session, mais elle ne conserve pas durablement les candidatures dans une base de données.
- Les photos sont placées dans uploads/ avec un nom aléatoire et l'accès direct est bloqué par .htaccess sur Apache. Sur un hébergement Nginx ou autre, configurez également le blocage ou stockez les fichiers hors du dossier public.
- Avant l'ouverture au public, ajouter une base de données et un espace administrateur, HTTPS, une politique de confidentialité, une durée de conservation des photos et une protection anti-spam.
- Les limites PHP de téléversement doivent être suffisantes pour recevoir la photo.
