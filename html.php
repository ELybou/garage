<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GARAGE PREMIUM</title>

  <link rel="stylesheet" href="CC2 (2).css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<nav class="navbar">
  <p class="nav-left">GARAGE<span> PREMIUM</span></p>

  <div class="nav-center">
    <ul class="links">
      <li><a href="html.php">Accueil</a></li>
      <li><a href="historique.php">Historique</a></li>
      <li><a href="Intervention.php">Intervention</a></li>
     

      <?php if (basename($_SERVER["PHP_SELF"]) === "html.php"): ?>
        <li><a href="logout.php">Déconnexion</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<div class="hero" id="Accueil">
  <h1 class="BIG">
    <span class="white-text">L'EXCELLENCE POUR</span><br>
    <span class="red-text">VOTRE VEHICULE</span>
  </h1>

  <p class="pc">
    <b>Entretien, réparation et customisation de haute précision.<br>
    Confiez votre voiture à des experts passionnés</b>
  </p>
</div>

<section class="coma1">
  <ul class="stats">
    <li><p class="n1">15+</p>Années d'expertise</li>
    <li><p class="n1">5K+</p>Clients satisfaits</li>
    <li><p class="n1">100%</p>Garantie qualité</li>
  </ul>
</section>

<h2 id="Services">Nos Services</h2>

<section class="coma">
  <ul class="services-list">
    <li>
      <p class="n1"><i class="fa-solid fa-screwdriver-wrench"></i></p>
      <strong>Mécanique Générale</strong><br><br>
      Révision, Vidange, Freinage<br>
      Un entretien rigoureux pour une longévité maximale.
    </li>

    <li>
      <p class="n1"><i class="fa-solid fa-bolt"></i></p>
      <strong>Diagnostic Électrique</strong><br><br>
      Analyse complète des systèmes du véhicule<br>
      avec outils de diagnostic dernière génération.
    </li>

    <li>
      <p class="n1"><i class="fa-solid fa-oil-can"></i></p>
      <strong>Vidange</strong><br><br>
      Vidange régulière pour protéger le moteur et garantir des performances optimales.
    </li>

    <li>
      <p class="n1"><i class="fa-solid fa-triangle-exclamation"></i></p>
      <strong>Freinage</strong><br><br>
      Système de freinage sécurisé pour une conduite fiable.
    </li>

    <li>
      <p class="n1"><i class="fa-solid fa-spray-can"></i></p>
      <strong>Carrosserie & Peinture</strong><br><br>
      Remise à neuf, débosselage et peinture<br>
      pour un rendu impeccable.
    </li>

    <li>
      <p class="n1"><i class="fa-solid fa-car"></i></p>
      <strong>Pneumatiques</strong><br><br>
      Montage, équilibrage et géométrie<br>
      pour conduite sûre et stable.
    </li>
  </ul>
</section>

<footer>
  <p class="deroite"><b>©️ 2026 Garage Premium. Tous droits réservés</b></p>
</footer>

</body>
</html>