# MonCV

# Générateur de CV en ligne avec export PDF

Ce projet permet à un utilisateur de créer un CV professionnel en ligne, de le prévisualiser et de le télécharger au format PDF. 
Il utilise HTML, CSS, Bootstrap et JavaScript pour le front-end, et PHP avec Dompdf pour le PDF.

MonCV/
│
├─ index.php           # Page principale avec le formulaire et la preview
├─ export.php          # Génération du PDF avec Dompdf
├─ assets/
│   ├─ css/style.css   # Styles pour la preview
│   └─ js/script.js    # Scripts JS pour formulaire dynamique et preview
├─ vendor/             # Dépendances Composer (Dompdf)
└─ README.md           # Ce fichier

- PHP 7.2 ou supérieur
- Composer
- Serveur local (Apache, Nginx, ou PHP intégré)
- Navigateur moderne

1. Copier les fichiers dans votre serveur local.
2. Installer Dompdf avec Composer : 
   composer require dompdf/dompdf
3. Vérifier que le dossier vendor/ contient Dompdf.

1. Ouvrir index.php dans le navigateur.
2. Remplir le formulaire :
   - Informations générales
   - Expériences professionnelles
   - Formations
   - Compétences
   - Réseaux sociaux
   - Langages / Technologies
   - Photo de profil (optionnelle)
3. La preview s'affiche en temps réel.
4. Cliquer sur "Télécharger le CV en PDF" pour générer le PDF.

- Formulaire dynamique (ajout/suppression)
- Prévisualisation en temps réel
- Export PDF fidèle à la preview
- Photo de profil
- Réseaux sociaux et liens
- Langages / Technologies
- Expériences, formations, compétences
- Responsive grâce à Bootstrap

- Dompdf ne supporte pas toutes les propriétés CSS modernes (flex, grid, animations)
- Les images doivent être au format JPG, PNG ou GIF

- Modifier assets/css/style.css pour changer couleurs et typographie
- Modifier export.php pour ajuster styles du PDF

- Toujours valider les données côté serveur
- Utiliser les boutons "+ Ajouter" pour ajouter expériences/formations/compétences

Projet réalisé par SALL

- Dompdf Documentation: https://github.com/dompdf/dompdf
- Bootstrap Documentation: https://getbootstrap.com/docs/5.3/getting-started/introduction/

