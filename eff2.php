<?php
$conn = new mysqli("localhost", "root", "", "chaudiere1");

// Vérifie la connexion
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données
    $pression   = isset($_POST['valeur']) ? floatval($_POST['valeur']) : null;
    $niveau     = isset($_POST['valeur1']) ? floatval($_POST['valeur1']) : null;
    $salinite   = isset($_POST['valeur4']) ? floatval($_POST['valeur4']) : null;
    $debit   = isset($_POST['valeur5']) ? floatval($_POST['valeur5']) : null;
    $debitf   = isset($_POST['valeur6']) ? floatval($_POST['valeur6']) : null;
    $etatPompefuel  = isset($_POST['etat11']) ? $_POST['etat11'] : null;
    $etatPompeeau  = isset($_POST['etat12']) ? $_POST['etat12'] : null;
    $etatPompevent  = isset($_POST['etat13']) ? $_POST['etat13'] : null;
    $etatetincelle  = isset($_POST['etat14']) ? $_POST['etat14'] : null;
    $temperature  = isset($_POST['valeur7']) ? $_POST['valeur7'] : null;
    $rendement  = isset($_POST['valeurr']) ? $_POST['valeurr'] : null;
    $etatPompefuel2  = isset($_POST['etat15']) ? $_POST['etat15'] : null;
    $etatPompeeau2  = isset($_POST['etat16']) ? $_POST['etat16'] : null;

    
    if (!is_null($pression)) {

        $capteur = "pression";
        $unite = "bar";
        if ($pression < 8.0) {
            $alerte = "basse pression";
        } elseif ($pression > 15.0) {
            $alerte = "haute pression";
        } else {
            $alerte = "aucune";
        }

        $sql1 = "INSERT INTO mesure (capteur, valeur, unite, alerte) 
                 VALUES ('$capteur', '$pression', '$unite', '$alerte')";
        $conn->query($sql1);
    }

    // Enregistrement du niveau d'eau
    if (!is_null($niveau)) {
        $capteur1 = "niv";
        $unite1 = "%";
        if ($niveau < 30.0) {
            $alerte = "niveau bas";
        } elseif ($niveau > 90.0) {
            $alerte = "niveau haut";
        } else {
            $alerte = "aucune";
        }
        $sql2 = "INSERT INTO niv_eau (capteur1, valeur1, unite1, alerte) 
                 VALUES ('$capteur1', '$niveau', '$unite1', '$alerte')";
        $conn->query($sql2);
    }
    
    
    if (!is_null($salinite)) {
        $capteur4 = "sal";
        $unite = "µs";
        $sql4 = "INSERT INTO sal_chaudi (capteur4, valeur4, unite) 
                 VALUES ('$capteur4', '$salinite', '$unite')";
        $conn->query($sql4);
    }
    if (!is_null($debit)) {
        $capteur5 = "deb";
        $unite5 = "kg/h";
        $sql5 = "INSERT INTO debit_vapeur (capteur5, valeur5, unite5) 
                 VALUES ('$capteur5', '$debit', '$unite5')";
        $conn->query($sql5);
    }
    if (!is_null($debitf)) {
        $capteur6 = "fuel";
        $unite6 = "kg/h";
        $sql6 = "INSERT INTO deebit_fuel (capteur6, valeur6, unite6) 
                 VALUES ('$capteur6', '$debitf', '$unite6')";
        $conn->query($sql6);
    }
    if (!is_null($rendement)) {
        $uniter = "%";
        $sql13 = "INSERT INTO rendement_production (valeurr, uniter) 
                 VALUES ( '$rendement', '$uniter')";
        $conn->query($sql13);
    }
    if (!is_null($etatPompefuel)) {
        $capteur11 = "pompe_fuel";
        $sql7 = "INSERT INTO pompefuel (capteur11, etat11, horodatage) 
                VALUES ('$capteur11', '$etatPompefuel', NOW())";
        $conn->query($sql7);
    }
    
    if (!is_null($etatPompeeau)) {
        $capteur12 = "pompe_eau";
        $sql8 = "INSERT INTO pompeeau (capteur12, etat12, horodatage) 
                VALUES ('$capteur12', '$etatPompeeau', NOW())";
        $conn->query($sql8);
    }
    
    if (!is_null($etatPompevent)) {
        $capteur13 = "pompe_vent";
        $sql9 = "INSERT INTO ventillateur (capteur13, etat13, horodatage) 
                VALUES ('$capteur13', '$etatPompevent', NOW())";
        $conn->query($sql9);
    }
    
    if (!is_null($etatetincelle)) {
        $capteur14 = "etincelle";
        $sql10 = "INSERT INTO etincellite (capteur14, etat14, horodatage) 
                VALUES ('$capteur14', '$etatetincelle', NOW())";
        $conn->query($sql10);
    }
    if (!is_null($temperature)) {
        $capteur7 = "temperature";
        $unite7 = "°C";
        $sql11 = "INSERT INTO temperature_fumee (capteur7, valeur7, unite7) 
                 VALUES ('$capteur7', '$temperature', '$unite7')";
        $conn->query($sql11);
    }
    if (!is_null($etatPompefuel2)) {
        $capteur15 = "pompe_fuel2";
        $sql12 = "INSERT INTO pompefuel2 (capteur15, etat15, horodatage) 
                VALUES ('$capteur15', '$etatPompefuel2', NOW())";
        $conn->query($sql12);
    }
    
    if (!is_null($etatPompeeau2)) {
        $capteur16 = "pompe_eau2";
        $sql13 = "INSERT INTO pompeeau2 (capteur16, etat16, horodatage) 
                VALUES ('$capteur16', '$etatPompeeau2', NOW())";
        $conn->query($sql13);
    }
    $defaut = [];
     if ($etatPompefuel == "en arret" && $etatPompefuel2 == "en arret") {
      $defaut[] = "Aucune Pompe Fuel en marche";
      }
     if ($etatPompevent == "en arret") {
     $defaut[] = "Pompe Ventilateur arrêtée";
     }
     if ($etatetincelle == "absence") {
        $defaut[] = "Étincelle inactive";
    }
if (!empty($defaut)) {
        $defautTexte = implode(" | ", $defaut);
        $sql_defaut = "INSERT INTO historique_defaut (defaut, horodatage)
                       VALUES ('$defautTexte', NOW())";
        $conn->query($sql_defaut);
    
   }
    
   

    echo "✅ Données enregistrées avec succès.";
} else {
    echo "❌ Requête invalide. Utilisez POST.";
}

$conn->close();
?>