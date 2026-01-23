<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'vendor/autoload.php';
use Dompdf\Dompdf;

// Récupération des données POST
$prenom = $_POST['prenom'] ?? '';
$nom = $_POST['nom'] ?? '';
$titre = $_POST['titre'] ?? '';
$email = $_POST['email'] ?? '';
$telephone = $_POST['telephone'] ?? '';
$resume = $_POST['resume'] ?? '';

// Expériences
$experience_poste = $_POST['experience_poste'] ?? [];
$experience_entreprise = $_POST['experience_entreprise'] ?? [];
$experience_debut = $_POST['experience_debut'] ?? [];
$experience_fin = $_POST['experience_fin'] ?? [];
$experience_mission = $_POST['experience_mission'] ?? [];

// Formations
$formation_diplome = $_POST['formation_diplome'] ?? [];
$formation_ecole = $_POST['formation_ecole'] ?? [];
$formation_debut = $_POST['formation_debut'] ?? [];
$formation_fin = $_POST['formation_fin'] ?? [];

$photoBase64 = '';
if(isset($_FILES['photo']) && $_FILES['photo']['tmp_name']){
    $imageData = file_get_contents($_FILES['photo']['tmp_name']);
    $photoBase64 = 'data:'.mime_content_type($_FILES['photo']['tmp_name']).';base64,'.base64_encode($imageData);
}

// Compétences
$skill_name = $_POST['skill_name'] ?? [];
$skill_level = $_POST['skill_level'] ?? [];

if (empty($prenom) && empty($nom)) {
    die("Erreur : CV non généré");
}

// Réseaux sociaux
$html .= '<h3>Réseaux sociaux</h3>';
if(isset($_POST['social_name'])){
    foreach($_POST['social_name'] as $i => $social){
        if(!empty($social) && !empty($_POST['social_link'][$i])){
            $html .= '<p>'.htmlspecialchars($social).': <a href="'.htmlspecialchars($_POST['social_link'][$i]).'">'.htmlspecialchars($_POST['social_link'][$i]).'</a></p>';
        }
    }
}

// Langages / Technologies
$html .= '<h3>Langages / Technologies</h3>';
if(isset($_POST['language_name'])){
    foreach($_POST['language_name'] as $i => $lang){
        if(!empty($lang)){
            $html .= '<p>'.htmlspecialchars($lang).' ('.htmlspecialchars($_POST['language_level'][$i]).')</p>';
        }
    }
}


// Génération du HTML compatible Dompdf
$html = '<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
body { font-family: DejaVu Sans, sans-serif; margin:0; padding:0; }
table { width:100%; border-collapse: collapse; }
td { vertical-align: top; padding:15px; }
.cv-left { background:#111; color:#fff; width:35%; }
.cv-right { background:#fff; color:#000; width:65%; }
h2,h3,h4 { margin:0; }
ul { padding-left:15px; }
li { margin-bottom:5px; }
</style>
</head>
<body>
<table>
<tr>
<td class="cv-left">
<h2>'.htmlspecialchars($prenom).' '.htmlspecialchars($nom).'</h2>
<p>'.htmlspecialchars($titre).'</p>
<h4>Contact</h4>
<p>Email: '.htmlspecialchars($email).'</p>
<p>Téléphone: '.htmlspecialchars($telephone).'</p>
<h4>Compétences</h4>
<ul>';

foreach ($skill_name as $i => $skill) {
    $html .= '<li>'.htmlspecialchars($skill).' ('.htmlspecialchars($skill_level[$i]).')</li>';
}

$html .= '</ul>
</td>
<td class="cv-right">
<h3>Profil</h3>
<p>'.nl2br(htmlspecialchars($resume)).'</p>
<h3>Expériences</h3>';

foreach ($experience_poste as $i => $poste) {
    if (!empty($poste)) {
        $html .= '<p><strong>'.htmlspecialchars($poste).'</strong> – '.htmlspecialchars($experience_entreprise[$i]).'<br>'.
                 htmlspecialchars($experience_debut[$i]).' - '.htmlspecialchars($experience_fin[$i]).'<br>'.
                 nl2br(htmlspecialchars($experience_mission[$i])).'</p>';
    }
}

$html .= '<h3>Formations</h3>';

foreach ($formation_diplome as $i => $dip) {
    if (!empty($dip)) {
        $html .= '<p><strong>'.htmlspecialchars($dip).'</strong> – '.htmlspecialchars($formation_ecole[$i]).'<br>'.
                 htmlspecialchars($formation_debut[$i]).' - '.htmlspecialchars($formation_fin[$i]).'</p>';
    }
}

$html .= '</td></tr></table></body></html>';

// Génération PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4','portrait');
$dompdf->render();
$dompdf->stream("cv.pdf", ["Attachment" => true]);
