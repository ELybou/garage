<?php
require "auth.php";
require "config.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) {
  header("Location: historique.php");
  exit;
}

$sql = "SELECT id, matricule, modele, nom, telephone, date_intervention, type, description
        FROM interventions
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);

if (!$row) {
  die("Intervention introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Modifier intervention</title>
  <link rel="stylesheet" href="CC2 (2).css">
</head>
<body>

<header class="navbar">
  <h2 class="nav-left">GARAGE <span>PREMIUM</span></h2>
  <ul class="links">
    <li><a href="historique.php">Historique</a></li>
    <li><a href="logout.php">Déconnexion</a></li>
  </ul>
</header>

<main class="wrap">
  <h1 class="page-title">Modifier l’intervention</h1>

  <div class="form-wrap">
    <form method="POST" action="update_intervention.php">
      <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">

      <div class="form-grid">
        <div class="field">
          <label>Matricule</label>
          <input class="input" name="matricule" required value="<?= htmlspecialchars($row["matricule"]) ?>">
        </div>

        <div class="field">
          <label>Modèle</label>
          <input class="input" name="modele" required value="<?= htmlspecialchars($row["modele"]) ?>">
        </div>

        <div class="field">
          <label>Client (Nom)</label>
          <input class="input" name="nom" required value="<?= htmlspecialchars($row["nom"]) ?>">
        </div>

        <div class="field">
          <label>Téléphone</label>
          <input class="input" name="telephone" required value="<?= htmlspecialchars($row["telephone"]) ?>">
        </div>

        <div class="field">
          <label>Date</label>
          <input class="input" type="date" name="date_intervention" required value="<?= htmlspecialchars($row["date_intervention"]) ?>">
        </div>

        <div class="field">
          <label>Type</label>
          <input class="input" name="type" required value="<?= htmlspecialchars($row["type"]) ?>">
        </div>

        <div class="field" style="grid-column:1/-1;">
          <label>Description</label>
          <textarea class="input" name="description" required><?= htmlspecialchars($row["description"]) ?></textarea>
        </div>
      </div>

      <div class="form-actions">
        <a class="btn btn-primary" href="historique.php">Annuler</a>
        <button class="btn btn-primary" type="submit">Enregistrer</button>
      </div>
    </form>
  </div>
</main>


</body>
</html>