<?php
$conn = new mysqli("localhost", "root", "", "chaudiere");

// Vérifie la connexion
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données
    $pression   = isset($_POST['pression']) ? floatval($_POST['pression']) : null;
    $niveau     = isset($_POST['niveau']) ? floatval($_POST['niveau']) : null;
    $etatPompe  = isset($_POST['valeur3']) ? $_POST['valeur3'] : null;
    $salinite   = isset($_POST['valeur4']) ? floatval($_POST['valeur4']) : null;
    $debit   = isset($_POST['valeur5']) ? floatval($_POST['valeur5']) : null;
    $debitf   = isset($_POST['valeur6']) ? floatval($_POST['valeur6']) : null;
    

    // Enregistrement de la pression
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

        $sql1 = "INSERT INTO mesures (capteur, valeur, unite, alerte) 
                 VALUES ('$capteur', '$pression', '$unite', '$alerte')";
        $conn->query($sql1);
    }

    // Enregistrement du niveau d'eau
    if (!is_null($niveau)) {
        $capteur = "niv";
        $unite = "%";
        if ($niveau < 30.0) {
            $alerte = "niveau bas";
        } elseif ($niveau > 90.0) {
            $alerte = "niveau haut";
        } else {
            $alerte = "aucune";
        }
        $sql2 = "INSERT INTO niveau_eau (capteur, valeur, unite, alerte) 
                 VALUES ('$capteur', '$niveau', '$unite', '$alerte')";
        $conn->query($sql2);
    }
    if (!is_null($etatPompe)) {
        $capteur3 = "etat_pompe";
        $sql3 = "INSERT INTO pompe_fuel (capteur3,valeur3, horodotage) 
                 VALUES ('$capteur3','$etatPompe', NOW())";
        $conn->query($sql3);
    }
    if (!is_null($salinite)) {
        $capteur4 = "sal";
        $unite = "µs";
        $sql4 = "INSERT INTO sal_chaud (capteur4, valeur4, unite) 
                 VALUES ('$capteur4', '$salinite', '$unite')";
        $conn->query($sql4);
    }
    if (!is_null($debit)) {
        $capteur5 = "deb";
        $unite5 = "kg/h";
        $sql5 = "INSERT INTO debit_vap (capteur5, valeur5, unite5) 
                 VALUES ('$capteur5', '$debit', '$unite5')";
        $conn->query($sql5);
    }
    if (!is_null($debitf)) {
        $capteur6 = "fuel";
        $unite6 = "l/h";
        $sql6 = "INSERT INTO debit_fuel (capteur6, valeur6, unite6) 
                 VALUES ('$capteur6', '$debitf', '$unite6')";
        $conn->query($sql6);
    }

    
   

    echo "✅ Données enregistrées avec succès.";
} else {
    echo "❌ Requête invalide. Utilisez POST.";
}

$conn->close();
?>