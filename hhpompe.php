<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "chaudiere";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Erreur de connexion: " . $conn->connect_error);
}

$sql = "SELECT * FROM pompe_fuel WHERE capteur3='etat_pompe' ORDER BY horodotage DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Historique de la Pompe</title>
</head>
<body>
    <h2>Historique de l'état de la pompe</h2>
    <table border="1">
        <tr>
            <th>Temps</th>
            <th>État</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['horodotage'] ?></td>
            <td><?= $row['valeur3'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

<?php $conn->close(); ?>
