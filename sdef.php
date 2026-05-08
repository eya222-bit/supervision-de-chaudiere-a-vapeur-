<?php
// Connexion à la base
$conn = new mysqli("localhost", "root", "", "les_pompes");


$etatPompefuel = $conn->query("SELECT etat11 FROM pompef WHERE capteur11='pompe_fuel' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$etatPompeeau = $conn->query("SELECT etat12 FROM pompee WHERE capteur12='pompe_eau' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$etatPompevent = $conn->query("SELECT etat13 FROM pompev WHERE capteur13='pompe_vent' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$etatetincelle = $conn->query("SELECT etat14 FROM etincellee WHERE capteur14='etincelle' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Supervision </title>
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
    .etat { font-size: 32px; margin-top: 10px; }
    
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
      height: 135px;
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

    .etats {
      font-size: 24px;
      color: #2c3e50;
    }
  </style>
</head>
<body>
<div class="header">
    <img src="m.png" alt="m">
    <div class="operatrice">Opératrice : Eya Rmedi</div>
</div>

<h2>🖥️supervision bruleur</h2>

<p style="color: #666;">chaudière à vapeur : <strong><?= date("d/m/Y H:i:s") ?></strong></p>
<div class="box">
  <div class="titre">🚧 Pompe Fuel</div>
  <div class="etat"><?= $etatPompefuel['etat11'] ?></div>
</div>

<div class="box">
  <div class="titre">🚧 Pompe Eau</div>
  <div class="etat"><?= $etatPompeeau['etat12'] ?></div>
</div>

<div class="box">
  <div class="titre">🚧 Pompe Ventilateur</div>
  <div class="etat"><?= $etatPompevent['etat13'] ?></div>
</div>
<div class="box">
  <div class="titre">🚧 etincelle</div>
  <div class="etat"><?= $etatetincelle['etat14'] ?></div>
</div>
<div class="box">
  <div class="titre">🔥 État Brûleur</div>
  <div class="etat">
    <?php
      if (
          $etatPompefuel['etat11'] == "en marche" &&
          $etatPompeeau['etat12'] == "en marche" &&
          $etatPompevent['etat13'] == "en marche" &&
          $etatetincelle['etat14'] == "presence"
      ) {
          echo "🟢 BRULEUR ON";
      } else {
          echo "🔴 BRULEUR OFF";
      }
    ?>
  </div>
</div>




