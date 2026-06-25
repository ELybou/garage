<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Interventions - Garage Premium</title>
  <link rel="stylesheet" href="CC2 (2).css">
</head>

<body>

<nav class="navbar">
  <div class="nav-left">GARAGE<span> PREMIUM</span></div>

  <ul class="links">
    <li><a href="html.php">Accueil</a></li>
    <li><a href="historique.php">Historique</a></li>
    <li><a href="Intervention.php">Intervention</a></li>
   
  </ul>
</nav>

<!-- HERO HEADER -->
<div class="hero">
  <h1 class="BIG">
    <span class="white-text">Nouvelle</span><br>
    <span class="red-text">Intervention</span>
  </h1>

  
</div>

<!-- FORM -->
<section class="cnt">
  <div class="Children1">

    <h2 class="h">Informations du véhicule</h2>

 
    <form action="save_intervention.php" method="POST">

      <label>Matricule</label>
      <input type="text" name="matricule" placeholder="Ex: 1234 AT 10" required>

      <label>Modèle</label>
      <input type="text" name="modele" placeholder="Ex: Corolla" required>

      <label>Client (Nom)</label>
      <input type="text" name="nom" placeholder="Ex: Meïmoune" required>

      <label>Téléphone</label>
      <input type="tel" name="telephone" placeholder="Ex: +222 36 00 00 00" required>

      <h2 class="h">Détails de l’intervention</h2>

      <label>Date</label>
      <input type="date" name="date_intervention" required>
      
      

    
     

      <label>Type d’intervention</label>
      <select name="type" required>
        <option value="">-- Choisir --</option>
        <option>Révision / Entretien</option>
        <option>Vidange</option>
        <option>Freinage</option>
        <option>Diagnostic électrique</option>
        <option>Pneumatiques</option>
        <option>Carrosserie & Peinture</option>
        <option>Autre</option>
      </select>

      
      <label>Description</label>
      <textarea name="description" rows="4" placeholder="Décris ce qui a été fait..." required></textarea>

      <button type="submit" class="bt">Enregistrer l’intervention</button>

    </form>

  </div>
</section>

<footer>
  <p class="deroite">©️ 2026 Garage Premium. Tous droits réservés</p>
</footer>

</body>
</html>