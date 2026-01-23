<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Générateur de CV</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">

<div class="container my-4">
  <div class="row">

    <div class="col-md-5">

      <form method="POST" action="export.php" id="cvForm">

        <!-- CHAMP CACHÉ POUR LE PDF -->
        <input type="hidden" name="cv_html" id="cv_html">

        <h4>Informations générales</h4>
        <input class="form-control mb-2" name="prenom" placeholder="Prénom" required>
        <input class="form-control mb-2" name="nom" placeholder="Nom" required>
        <input class="form-control mb-2" name="titre" placeholder="Titre professionnel" required>
        <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
        <input class="form-control mb-2" name="telephone" placeholder="Téléphone" required>
        <textarea class="form-control mb-3" name="resume" placeholder="Profil"></textarea>
        
        <h4>Réseaux sociaux</h4>
        <div id="socials"></div>
        <button type="button" class="btn btn-success btn-sm mb-3" onclick="addSocial()">
        + Ajouter réseau social
        </button>

        <h4>Langages / Technologies</h4>
        <div id="languages"></div>
        <button type="button" class="btn btn-success btn-sm mb-3" onclick="addLanguage()">
        + Ajouter langage
        </button>


        <h4>Expériences</h4>
        <div id="experiences"></div>
        <button type="button" class="btn btn-success btn-sm mb-3" onclick="addExperience()">
          + Ajouter expérience
        </button>

        <h4>Formations</h4>
        <div id="formations"></div>
        <button type="button" class="btn btn-success btn-sm mb-3" onclick="addFormation()">
          + Ajouter formation
        </button>

        <h4>Compétences</h4>
        <div id="skills"></div>
        <button type="button" class="btn btn-success btn-sm mb-3" onclick="addSkill()">
          + Ajouter compétence
        </button>
        

        <!-- BOUTON PDF -->
        <button type="button" class="btn btn-success" onclick="submitPDF()">
          Télécharger le CV en PDF
        </button>

      </form>
    </div>

    <!-- COLONNE DROITE : PREVIEW -->
    <div class="col-md-7">

      <div id="cv-preview" class="cv shadow">

        <div class="cv-left">
          <h2 id="p_nom">Nom Prénom</h2>
          <p id="p_titre"></p>

          <h4>Contact</h4>
          <p id="p_email"></p>
          <p id="p_tel"></p>

          <h4>Compétences</h4>
          <ul id="p_skills"></ul>
        </div>

        <div class="cv-right">
          <h3>Profil</h3>
          <p id="p_resume"></p>

          <h3>Expériences</h3>
          <div id="p_experiences"></div>

          <h3>Formations</h3>
        <div id="p_formations"></div>
            <h3>Réseaux sociaux</h3>
        <div id="p_socials"></div>

        <h3>Langages / Technologies</h3>
        <div id="p_languages"></div>

        </div>

      </div>

    </div>

  </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
