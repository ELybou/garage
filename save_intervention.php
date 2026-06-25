
<?php
require "auth.php";
require "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: Intervention.php");
  exit;
}

$matricule = trim($_POST["matricule"] ?? "");
$modele    = trim($_POST["modele"] ?? "");
$nom       = trim($_POST["nom"] ?? "");
$telephone = trim($_POST["telephone"] ?? "");
$date      = trim($_POST["date_intervention"] ?? "");
$type      = trim($_POST["type"] ?? "");
$desc      = trim($_POST["description"] ?? "");

if ($matricule==="" || $modele==="" || $nom==="" || $telephone==="" || $date==="" || $type==="" || $desc==="") {
  die("Champs obligatoires manquants.");
}

$sql = "INSERT INTO interventions (matricule, modele, nom, telephone, date_intervention, type, description)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssssss", $matricule, $modele, $nom, $telephone, $date, $type, $desc);

if (!mysqli_stmt_execute($stmt)) {
  die("Erreur INSERT: " . mysqli_error($conn));
}

header("Location: historique.php?ok=1");
exit;