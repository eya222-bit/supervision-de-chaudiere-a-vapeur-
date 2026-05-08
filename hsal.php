<?php
$conn = new mysqli("localhost", "root", "", "chaudiere");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Requête pour la salinité
$salinite = $conn->query("SELECT * FROM sal_chaud ORDER BY horodatage DESC ");

// Requête pour la température

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique Salinité & Température fumée</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #333; }
        table {
            width: 90%;
            margin-bottom: 40px;
            border-collapse: collapse;
            box-shadow: 0 0 10px #ccc;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            padding: 8px 15px;
            background-color: #008cba;
            color: white;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h1>📊 Historique Salinité et Température de l'eau</h1>

<h2>🔹 Salinité de l'eau</h2>
<table>
    <tr><th>Horodatage</th><th>Capteur</th><th>Valeur</th><th>Unité</th></tr>
    <?php while($row = $salinite->fetch_assoc()): ?>
        <tr>
            <td><?= $row['horodatage'] ?></td>
            <td><?= $row['capteur4'] ?></td>
            <td><?= $row['valeur4'] ?></td>
            <td><?= $row['unite'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>




</body>
</html>