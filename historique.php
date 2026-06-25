<?php
require "auth.php";
require "config.php";

$q = trim($_GET["q"] ?? "");

$sql = "SELECT id, date_intervention, nom, telephone, matricule, modele, type, description
        FROM interventions";
$params = [];

if ($q !== "") {
  $sql .= " WHERE nom LIKE ? OR matricule LIKE ? OR modele LIKE ? OR type LIKE ?";
  $like = "%$q%";
  $params = [$like, $like, $like, $like];
}

$sql .= " ORDER BY date_intervention DESC";

if (!empty($params)) {
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "ssss", $params[0], $params[1], $params[2], $params[3]);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
} else {
  $result = mysqli_query($conn, $sql);
}

$rows = [];
while ($r = mysqli_fetch_assoc($result)) $rows[] = $r;

$ok = isset($_GET["ok"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Historique - Garage Premium</title>
  <link rel="stylesheet" href="CC2 (2).css">
</head>
<body>

<header class="navbar">
  <h2 class="nav-left">GARAGE <span>PREMIUM</span></h2>
  <ul class="links">
    <li><a href="html.php">Accueil</a></li>
    <li><a href="Intervention.php">Intervention</a></li>
  </ul>
</header>

<main class="wrap">
  <h1 class="page-title">Historique des réparations</h1>
 
  <?php if($ok): ?>
    <p class="page-sub" style="color:#b9ffb9;">✅ Intervention enregistrée.</p>
  <?php endif; ?>

  <form class="searchbar" method="GET">
    <input class="input" type="text" name="q"
      value="<?= htmlspecialchars($q) ?>"
      placeholder="Rechercher: client, matricule, type...">
    <button class="btn btn-primary">Rechercher</button>
  </form>

  <div class="actions">
    <a class="btn btn-primary" href="Intervention.php">Nouvelle intervention</a>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>Date</th>
          <th>Client</th>
          <th>Téléphone</th>
          <th>Matricule</th>
          <th>Modèle</th>
          <th>Type</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="8">Aucune intervention trouvée</td></tr>
      <?php endif; ?>

      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r["date_intervention"]) ?></td>
          <td><?= htmlspecialchars($r["nom"]) ?></td>
          <td><?= htmlspecialchars($r["telephone"]) ?></td>
          <td><?= htmlspecialchars($r["matricule"]) ?></td>
          <td><?= htmlspecialchars($r["modele"]) ?></td>
          <td><?= htmlspecialchars($r["type"]) ?></td>
          <td><?= htmlspecialchars($r["description"]) ?></td>
          
          <td>
            <a class="btn btn-primary"
               href="edit_intervention.php?id=<?= (int)$r["id"] ?>">Modifier</a>

            <a class="btn btn-primary"
               href="delete_intervention.php?id=<?= (int)$r["id"] ?>">Supprimer</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>

</body>
</html>