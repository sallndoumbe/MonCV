<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<style>
body {
    font-family: DejaVu Sans, sans-serif;
    margin: 0;
    padding: 0;
}

.cv {
    display: table;
    width: 100%;
}

.cv-left {
    display: table-cell;
    width: 35%;
    background: #111;
    color: #fff;
    padding: 20px;
    vertical-align: top;
}

.cv-right {
    display: table-cell;
    width: 65%;
    background: #fff;
    color: #000;
    padding: 20px;
    vertical-align: top;
}

h1, h2, h3, h4 {
    margin-top: 0;
}

.cv-right h3 {
    border-bottom: 2px solid #111;
    padding-bottom: 5px;
}

ul {
    padding-left: 15px;
}
</style>
</head>

<body>

<div class="cv">

<!-- COLONNE GAUCHE -->
<div class="cv-left">
    <h1><?= htmlspecialchars($prenom) ?> <?= htmlspecialchars($nom) ?></h1>
    <p><?= htmlspecialchars($titre) ?></p>

    <p><strong>Email :</strong><br><?= htmlspecialchars($email) ?></p>
    <p><strong>Téléphone :</strong><br><?= htmlspecialchars($telephone) ?></p>

    <h3>Compétences</h3>
    <ul>
        <?php foreach ($skill_name as $i => $s): ?>
            <?php if (!empty($s)): ?>
                <li><?= htmlspecialchars($s) ?> (<?= htmlspecialchars($skill_level[$i]) ?>)</li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
</div>

<!-- COLONNE DROITE -->
<div class="cv-right">

    <h3>Profil</h3>
    <p><?= nl2br(htmlspecialchars($resume)) ?></p>

    <h3>Expériences</h3>
    <?php foreach ($experience_poste as $i => $poste): ?>
        <?php if (!empty($poste)): ?>
            <p>
                <strong><?= htmlspecialchars($poste) ?></strong>
                – <?= htmlspecialchars($experience_entreprise[$i]) ?><br>
                <?= htmlspecialchars($experience_debut[$i]) ?> - <?= htmlspecialchars($experience_fin[$i]) ?><br>
                <?= nl2br(htmlspecialchars($experience_mission[$i])) ?>
            </p>
        <?php endif; ?>
    <?php endforeach; ?>

    <h3>Formations</h3>
    <?php foreach ($formation_diplome as $i => $dip): ?>
        <?php if (!empty($dip)): ?>
            <p>
                <strong><?= htmlspecialchars($dip) ?></strong>
                – <?= htmlspecialchars($formation_ecole[$i]) ?><br>
                <?= htmlspecialchars($formation_debut[$i]) ?> - <?= htmlspecialchars($formation_fin[$i]) ?>
            </p>
        <?php endif; ?>
    <?php endforeach; ?>

</div>

</div>
</body>
</html>
