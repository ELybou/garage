<?php
require "auth.php";
require "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: historique.php");
  exit;
}

$id        = (int)($_POST["id"] ?? 0);
$matricule = trim($_POST["matricule"] ?? "");
$modele    = trim($_POST["modele"] ?? "");
$nom       = trim($_POST["nom"] ?? "");
$telephone = trim($_POST["telephone"] ?? "");
$date      = trim($_POST["date_intervention"] ?? "");
$type      = trim($_POST["type"] ?? "");
$desc      = trim($_POST["description"] ?? "");

if ($id<=0 || $matricule==="" || $modele==="" || $nom==="" || $telephone==="" || $date==="" || $type==="" || $desc==="") {
  header("Location: historique.php");
  exit;
}

$sql = "UPDATE interventions
        SET matricule=?, modele=?, nom=?, telephone=?, date_intervention=?, type=?, description=?
        WHERE id=?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssssssi", $matricule, $modele, $nom, $telephone, $date, $type, $desc, $id);
mysqli_stmt_execute($stmt);

header("Location: historique.php");
exit;