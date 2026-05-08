<?php
$conn = new mysqli("localhost", "root", "", "les_pompes");

// Vérifie la connexion
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données
    $etatPompefuel  = isset($_POST['etat11']) ? $_POST['etat11'] : null;
    $etatPompeeau  = isset($_POST['etat12']) ? $_POST['etat12'] : null;
    $etatPompevent  = isset($_POST['etat13']) ? $_POST['etat13'] : null;
    $etatetincelle  = isset($_POST['etat14']) ? $_POST['etat14'] : null;
    if (!is_null($etatPompefuel)) {
        $capteur11 = "pompe_fuel";
        $sql1 = "INSERT INTO pompef (capteur11, etat11, horodatage) 
                VALUES ('$capteur11', '$etatPompefuel', NOW())";
        $conn->query($sql1);
    }
    
    if (!is_null($etatPompeeau)) {
        $capteur12 = "pompe_eau";
        $sql2 = "INSERT INTO pompee (capteur12, etat12, horodatage) 
                VALUES ('$capteur12', '$etatPompeeau', NOW())";
        $conn->query($sql2);
    }
    
    if (!is_null($etatPompevent)) {
        $capteur13 = "pompe_vent";
        $sql3 = "INSERT INTO pompev (capteur13, etat13, horodatage) 
                VALUES ('$capteur13', '$etatPompevent', NOW())";
        $conn->query($sql3);
    }
    
    if (!is_null($etatetincelle)) {
        $capteur14 = "etincelle";
        $sql4 = "INSERT INTO etincellee (capteur14, etat14, horodatage) 
                VALUES ('$capteur14', '$etatetincelle', NOW())";
        $conn->query($sql4);
    }
    $defaut = [];
     if ($etatPompefuel == "en arret") {
      $defaut[] = "Pompe Fuel arrêtée";
      }
    if ($etatPompeeau == "en arret") {
     $defaut[] = "Pompe Eau arrêtée";
     }
    if ($etatPompevent == "en arret") {
     $defaut[] = "Pompe Ventilateur arrêtée";
     }
     if ($etatetincelle == "absence") {
        $defaut[] = "Étincelle inactive";
    }
if (!empty($defaut)) {
        $defautTexte = implode(" | ", $defaut);
        $sql_defaut = "INSERT INTO historique_defauts (defaut, horodatage)
                       VALUES ('$defautTexte', NOW())";
        $conn->query($sql_defaut);
    
   }
    
   
   echo "✅ Données enregistrées avec succès.";
} else {
    echo "❌ Requête invalide. Utilisez POST.";
}

$conn->close();
?>



    
    
    