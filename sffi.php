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
$etatPompefuel2 = $conn->query("SELECT etat15 FROM pompefuel2 WHERE capteur15='pompe_fuel2' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();
$etatPompeeau2 = $conn->query("SELECT etat16 FROM pompeeau2 WHERE capteur16='pompe_eau2' ORDER BY horodatage DESC LIMIT 1")->fetch_assoc();


$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Supervision Chaudière</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f0f0f0;
      font-family: Arial, sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: left;
      padding: 10px 15px;
      background-color:rgba(172, 214, 248, 0.69);
      border-bottom: 2px solid #ccc;
      width: 1500px;
      height: 90px;
    }
    .operatrice {
      font-weight: bold;
      font-size: 20px;
      text-align: right;
      position: relative;
    }

    .header .logo {
      display: flex;
      align-items: left;
    }

    .header img {
      height: 100px;
    }

    
    .center {
      text-align: center;
      flex: 10;
    }

    .center h1 {
      margin: 5;
      font-size: 22px;
    }

    .center p {
      margin: 15px ;
      color: gray;
    }

    .content {
      text-align: center;
      margin-top: 30px;
    }
    .chaudiere-container {
      position: relative;
      width: 1490px;
      height: 590px;
      background-image: url('ic.png'); /* Remplace par ton image */
      background-size: cover;
      background-position: center;
      margin: 40px 0;
      border: 2px solid #ccc;
      border-radius: 18px;
      top: -41px
    }

    .valeur {
      position: absolute;
      background-color: rgba(255, 255, 255, 0.9);
      padding: 15px;
      border-radius: 15px;
      font-weight: bold;
      box-shadow: 0 0 11px rgba(0,0,0,0.2);
      font-size: 50px;
    }
    .etat { font-size: 32px; margin-top: 10px; }
    .alerte { font-size: 20px; margin-top: 10px; color: red; }
    .parametre {
    position: absolute;
    background: rgba(255, 255, 255, 0.85);
    padding: 8px 12px;
    border-radius: 10px;
    font-weight: bold;
    box-shadow: 0 0 6px rgba(0,0,0,0.2);
}

    /* Exemple de positionnement */
    .pressionp { position: absolute; top: 215px; left: 110px; transform: translateX(+300%);font-size: 27px;font-weight: bold;}
    .alertep { position: absolute; top: 240px; left: 110px; transform: translateX(+250%);font-size: 22px;font-weight: bold;color:rgb(213, 14, 14);}
    .niveau { position: absolute; top: 380px; right: 30px; transform: translateX(-500%);font-size: 28px;font-weight: bold; color:rgb(11, 162, 217);}
    .alertep1 { position: absolute; top: 400px; left: -2000px; transform: translateX(+1500%);font-size: 28px;font-weight: bold;color:rgb(213, 14, 14)}
    .salinite { position: absolute; top: 400px; left: 50px;transform: translateX(+400%);font-size: 28px;font-weight: bold; color:rgb(11, 162, 217); }
    .debit { position: absolute; top: 180px; left: 30px; transform: translateX(+350%);font-size: 27px;font-weight: bold; }
    .debitf { position: absolute; top: 250px; right: 400px; transform: translateX(-710%);font-size: 25px;font-weight: bold;}
    .etatPompeeau {position: absolute; bottom: 200px; left: 30px; transform: translateX(+1250%);top: 350px;font-weight: bold; }
    .etatPompefuel {position: absolute; bottom: 280px; right: 30px; transform: translateX(-1300%);font-weight: bold; }
    .etatPompeeau2 {position: absolute; bottom: 200px; left: 30px; transform: translateX(+1680%);top: 470px; font-weight: bold;}
    .etatPompefuel2 {position: absolute; bottom: 280px; right: 30px; transform: translateX(-1600%);top: 135px;font-weight: bold;}
    .etatPompevent {position: absolute; bottom: 90px; left: -100px;}
    .etatetincelle {position: absolute; bottom: 90px; right: 3000px; }
    .temperature { position: absolute; top: 150px; right: 50%; transform: translateX(+250%); font-size: 28px;font-weight: bold;}
    .etat {position: absolute; bottom: 220px; left: 370px; top: 430px; transform: translateX(-130%);}
    
    
    .zone-vapeur {
  position: absolute; /* adapte les coordonnées */
  top: 100px; /* à ajuster selon ton schéma */
  left: 600px;
  width: 100px;
  height: 150px;
  pointer-events: none; /* pour que ça ne gêne pas les clics */
}

.vapeur {
  position: absolute;
  bottom: 0;
  left: 50%;
  width: 50px;
  height: 60px;
  background: rgba(68, 70, 70, 0.82);
  border-radius: 70%;
  filter: blur(4px);
  animation: monter 3s infinite ease-in;
}

.vapeur:nth-child(2) {
  left: 30%;
  animation-delay: 1s;
}

.vapeur:nth-child(3) {
  right: 70%;
  animation-delay: 2s;
}

@keyframes monter {
  0% {
    transform: translateY(0) scale(1);
    opacity: 0.7;
  }
  100% {
    transform: translateY(-120px) scale(1.5);
    opacity: 0;
  }
}
.zone-vapeur {
  top: 180px;
  right: 4000px;
}
.flamme-zone {
  position: absolute; /* positionne la flamme dans le schéma */
  top: 410px; /* à adapter */
  left:460px;
  width: 200px;
  height: 400px;
  pointer-events: none;
  overflow: visible;
}

.flamme {
  font-size: 80px;
  animation: flammeanime 0.5s infinite alternate ease-in-out;
}

@keyframes flammeanime {
  0% {
    transform: translateX(0) scale(1);
    opacity: 1;
  }
  100% {
    transform: translateX(20px) scale(1.2);
    opacity: 0.7;
  }
}
.fumee-zone {
  position: absolute;
  top: 120px;
  left: 880px;
  width: 60px;
  height: 100px;
  pointer-events: none;
  overflow: visible;
  z-index: 1000;
}

.fumee {
  width: 40px;
  height: 40px;
  background: radial-gradient(circle, rgba(68,70,70,0.8) 70%, rgba(200,200,200,0.1) 70%);
  border-radius: 50%;
  position: absolute;
  bottom: 0;
  left: 30%;
  transform: translateX(-20%);
  animation: fumeee 3s infinite ease-in-out;
}

.fumee:nth-child(2) {
  left: 30%;
  animation-delay: 1s;
}

.fumee:nth-child(3) {
  left: 70%;
  animation-delay: 2s;
}

@keyframes fumeee {
  0% {
    transform: translateY(0) scale(1);
    opacity: 0.6;
  }
  50% {
    transform: translateY(-50px) scale(1.2);
    opacity: 0.3;
  }
  100% {
    transform: translateY(-100px) scale(1.4);
    opacity: 0;
  }
}





  </style>
</head>
<body>

<div class="header">
    <img src="m.png" alt="m">
    <div class="operatrice">Opératrice : Eya Rmedi</div>
    <div class="center">
      <h1> Supervision en Temps Réel </h1>
      <p>chaudière à vapeur  <strong><?= date("d/m/Y H:i:s") ?></strong></p>
    </div>
</div>

  <div class="chaudiere-container">
  <div class="pressionp"><?= $pression['valeur'] . " " . $pression['unite'] ?></div>
  <div class="alertep"><?= $pression['alerte'] != 'aucune' ? "⚠️ " . $pression['alerte'] : "✅" ?></div>
  <div class="niveau"><?= $niveau['valeur1'] . " " . $niveau['unite1'] ?></div>
  <div class="alertep1"><?= $niveau['alerte'] != 'aucune' ? "⚠️ " . $niveau['alerte'] : "✅  " ?></div>
  <div class="salinite"><?= $salinite['valeur4'] . " " . $salinite['unite'] ?></div>
  <div class="debit"><?= $debit['valeur5'] . " " . $debit['unite5'] ?></div>
  <div class="debitf"><?= $debitf['valeur6'] . " " . $debitf['unite6'] ?></div>
  <div class="etatPompefuel"><?= $etatPompefuel['etat11'] ?></div>
  <div class="etatPompeeau"><?= $etatPompeeau['etat12'] ?></div>
  <div class="etatPompevent"><?= $etatPompevent['etat13'] ?></div>
  <div class="etatetincelle"><?= $etatetincelle['etat14'] ?></div>
  <div class="temperature"><?= $temperature['valeur7'] . " " . $temperature['unite7'] ?></div>
  <div class="etatPompefuel2"><?= $etatPompefuel2['etat15'] ?></div>
  <div class="etatPompeeau2"><?= $etatPompeeau2['etat16'] ?></div>
  <div class="etat">
  <?php
       if (
        ($etatPompefuel['etat11'] == "en marche" || $etatPompefuel2['etat15'] == "en marche") &&
          $etatPompevent['etat13'] == "en marche" &&
          $etatetincelle['etat14'] == "presence"
      ) {
          echo "🟢 brûleur ON";
      } else {
          echo "🔴 brûleur OFF";
      }
  ?>
  </div>
  </div>
<div class="chaudiere-container">
  <div style="margin-top: -110px; display: flex; justify-content: center; gap: 25px;">
    <a href="alarme_eau.php" style="font-size: 18px; background-color: #ff0000; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        🚨 Les Alarmes d'eau
    </a>

    <a href="historique_default.php" style="font-size: 18px; background-color: #ff0000; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        🚨 Les défauts
    </a>

    <a href="alarme_pression.php" style="font-size: 18px; background-color: #ff0000; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        🚨 Les Alarmes de pression
    </a>

    <a href="graphdebit.php" style="font-size: 18px; background-color:rgb(16, 74, 10) ; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        ✅ Suivi du production
    </a>
    <a href="hrend.php" style="font-size: 18px; background-color:rgb(16, 74, 10) ; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        ✅ Rendement
    </a>
    <a href="acces.html" style="font-size: 18px; background-color:rgb(116, 126, 115) ; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
        Page d'acceuil
    </a>
</div>
 </div>



  <div class="zone-vapeur">
    <div class="vapeur"></div>
    <div class="vapeur"></div>
    <div class="vapeur"></div>
  </div>


<div class="fumee-zone">
  <div class="fumee"></div>
  <div class="fumee"></div>
  <div class="fumee"></div>
</div>


<?php if (isset($etat['etat']) && $etat['etat'] == '🟢brûleur ON') : ?>
  <div class="flamme-zone">
    <div class="flamme">🔥</div>
  </div>
<?php endif; ?>

<div class="flamme-zone">
  <div class="flamme">🔥</div>
</div>



  

</body>
</html>
