<?php
// Connexion à la base
$conn = new mysqli("localhost", "root", "", "chaudiere1");

// Dernière mesure de pression
$pression = $conn->query("SELECT * FROM mesure WHERE capteur='pression' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();

// Dernière mesure de niveau
$niveau = $conn->query("SELECT * FROM niv_eau WHERE capteur1='niv' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$salinite = $conn->query("SELECT * FROM sal_chaudi WHERE capteur4='sal' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$debit = $conn->query("SELECT * FROM debit_vapeur WHERE capteur5='deb' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$debitf = $conn->query("SELECT * FROM deebit_fuel WHERE capteur6='fuel' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$etatPompefuel = $conn->query("SELECT etat11 FROM pompefuel WHERE capteur11='pompe_fuel' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$etatPompeeau = $conn->query("SELECT etat12 FROM pompeeau WHERE capteur12='pompe_eau' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$etatPompevent = $conn->query("SELECT etat13 FROM ventillateur WHERE capteur13='pompe_vent' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$etatetincelle = $conn->query("SELECT etat14 FROM etincellite WHERE capteur14='etincelle' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$temperature = $conn->query("SELECT * FROM temperature_fumee WHERE capteur7='temperature' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();



$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Supervision en Temps Réel</title>
  <meta http-equiv="refresh" content="5">
  <style>
    body { font-family: Arial; text-align: center; background: #f9f9f9; padding: 20px; }
    .box {
      background: white;
      border-radius: 12px;
      display: inline-block;
      padding: 10px 10px;
      margin: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .titre { font-size: 20px; color: #555; }
    .valeur { font-size: 32px; margin-top: 12x; }
    .etat { font-size: 32px; margin-top: 10px; }
    .alerte { font-size: 20px; margin-top: 10px; color: red; }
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
      height: 100px;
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

<h2>🖥️Supervision en Temps Réel🖥️</h2>

<p style="color: #666;">chaudière à vapeur : <strong><?= date("d/m/Y H:i:s") ?></strong></p>

<div class="box">
  <div class="titre">pression</div>
  <div class="valeur"><?= $pression['valeur'] . " " . $pression['unite'] ?></div>
  <div class="alerte"><?= $pression['alerte'] != 'aucune' ? "⚠️ " . $pression['alerte'] : "✅ OK" ?></div>
</div>

<div class="box">
  <div class="titre">💧 Niveau d'eau</div>
  <div class="valeur1"><?= $niveau['valeur1'] . " " . $niveau['unite1'] ?></div>
  <div class="alerte"><?= $niveau['alerte'] != 'aucune' ? "⚠️ " . $niveau['alerte'] : "✅ OK" ?></div>
</div>

<div class="box">
  <div class="titre">💧 Salinité chaudière</div>
  <div class="valeur4"><?= $salinite['valeur4'] . " " . $salinite['unite'] ?></div>
</div>

<div class="box">
  <div class="titre">💧 Débit vapeur</div>
  <div class="valeur5"><?= $debit['valeur5'] . " " . $debit['unite5'] ?></div>
</div>

<div class="box">
  <div class="titre">💧 Débit fuel </div>
  <div class="valeur6"><?= $debitf['valeur6'] . " " . $debitf['unite6'] ?></div>
</div>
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
  <div class="titre"> température de fumée </div>
  <div class="valeur7"><?= $temperature['valeur7'] . " " . $temperature['unite7'] ?></div>
</div>
<div class="box">
  <div class="titre">🔥 État Brûleur</div>
  <div class="etat">
  <?php
       if (
          $etatPompefuel['etat11'] == "en marche" &&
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
<div class="box">
<div style="margin-top: 30px; text-align: center;">
    <a href="alarme_eau.php" style="font-size: 18px; background-color: #ff0000; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        🚨Les Alarmes d'Eau
    </a>
</div>
</div>
<div class="box">
<div style="margin-top: 50px; text-align: center;">
    <a href="historique_default.php" style="font-size: 18px; background-color: #ff0000; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        🚨Les défauts
    </a>
</div>
</div>
<div class="box">
<div style="margin-top: 50px; text-align: center;">
    <a href="alarme_pression.php" style="font-size: 18px; background-color: #ff0000; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        🚨Les Alarmes de pression
    </a>
</div>
</div>
<div class="box">
<div style="margin-top: 50px; text-align: center;">
    <a href="graphdebit.php" style="font-size: 18px; background-color:rgb(46, 128, 5); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        Suivi de production
    </a>
</div>
</div>
<div style="margin-top: 50px; text-align: center;">
    <a href="hrend.php" style="font-size: 18px; background-color:rgb(46, 128, 5); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        Rendement de production
    </a>
</div>



</body>
</html>