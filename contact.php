<?php
session_start();
require "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST["username"] ?? "");
  $password = trim($_POST["password"] ?? "");

  $sql = "SELECT * FROM users WHERE username=? AND password=? LIMIT 1";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "ss", $username, $password);
  mysqli_stmt_execute($stmt);

  $result = mysqli_stmt_get_result($stmt);
  $user = mysqli_fetch_assoc($result);

  if ($user) {
    $_SESSION["user"] = $user["username"];
    header("Location: html.php");
    exit;
  } else {
    $error = "Username ou mot de passe incorrect";
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Garage Premium - Login</title>
  <link rel="stylesheet" href="CC2 (2).css">
</head>

<body>
  <div class="hero">
    <div class="Children1">
      <h1 class="h"><span>GARAGE</span> PREMIUM</h1>
      

      <?php if ($error !== ""): ?>
        <p class="pp" style="color:#ffb3b3;"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="POST" action="contact.php">
        <label>Nom d’utilisateur</label>
        <input type="text" name="username" placeholder="Username" required>

        <label>Mot de passe</label>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" class="bt">Se connecter</button>
      </form>
    </div>
  </div>
</body>
</html>