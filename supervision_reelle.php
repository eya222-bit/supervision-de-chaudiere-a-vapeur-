<?php
// Connexion à la base
$conn = new mysqli("localhost", "root", "", "chaudiere");

// Dernière mesure de débit
$debit = $conn->query("SELECT * FROM mesures WHERE capteur='pression' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();

// Dernière mesure de niveau
$niveau = $conn->query("SELECT * FROM niveau_eau WHERE capteur='niv' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Supervision en Temps Réel</title>
  <meta http-equiv="refresh" content="5">
  <style>
    body { font-family: Arial; text-align: center; background: #f9f9f9; padding: 30px; }
    .box {
      background: white;
      border-radius: 12px;
      display: inline-block;
      padding: 20px 40px;
      margin: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .titre { font-size: 20px; color: #555; }
    .valeur { font-size: 32px; margin-top: 10px; }
    .alerte { font-size: 16px; margin-top: 10px; color: red; }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: left;
      padding: 10px 20px;
      background-color:rgb(240, 240, 240);
      border-bottom: 2px solid #ccc;
    }

    .header .logo {
      display: flex;
      align-items: left;
    }

    .header img {
      height: 135px; /* 👈 Taille réduite */ 
    }

    
    .operatrice {
      font-weight: bold;
      font-size: 20px;
      text-align: right;
    }

    .content {
      text-align: center;
      margin-top: 30px;
    }

    .valeurs {
      font-size: 24px;
      color: #2c3e50;
    }
  </style>
</head>
<body>
<div class="header">
    <img src="m.png" alt="m"> <!-- Remplace logo.png par le nom de ton image -->
    <div class="operatrice">Opératrice : Eya Rmedi</div>
  </div>

<h2>🖥️Supervision en Temps Réel🖥️</h2>

<p style="color: #666;">chaudière à vapeur : <strong><?= date("d/m/Y H:i:s") ?></strong></p>

<div class="box">
  <div class="titre"> pression</div>
  <div class="valeur"><?= $debit['valeur'] . " " . $debit['unite'] ?></div>
  <div class="alerte"><?= $debit['alerte'] != 'aucune' ? "⚠️ " . $debit['alerte'] : "✅ OK" ?></div>
</div>

<div class="box">
  <div class="titre">💧 Niveau d'eau</div>
  <div class="valeur"><?= $niveau['valeur'] . " " . $niveau['unite'] ?></div>
  <div class="alerte"><?= $niveau['alerte'] != 'aucune' ? "⚠️ " . $niveau['alerte'] : "✅ OK" ?></div>
</div>

</body>
</html>
