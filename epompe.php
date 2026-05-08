<?php
$host = "localhost";
$dbname = "chaudiere";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ Connexion échouée: " . $conn->connect_error);
}

if (isset($_POST['capteur3']) && isset($_POST['valeur3'])) {
    $capteur3 = $_POST['capteur3'];
    $valeur3 = $_POST['valeur3'];

    $sql = "INSERT INTO pompe_fuel (capteur3, valeur3, horodotage ) VALUES ('$capteur3', '$valeur3', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Données insérées avec succès.";
    } else {
        echo "❌ Erreur: " . $conn->error;
    }
} else {
    echo "⚠️ Données manquantes.";
}

$conn->close();
?>

