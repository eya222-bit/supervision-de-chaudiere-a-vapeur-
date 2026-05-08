<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "chaudiere1";

// Connexion à MySQL
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}

// Requête pour récupérer les rendements
$sql = "SELECT * FROM rendement_production ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique du rendement</title>
    <style>
        table {
            width: 80%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <div style="text-align: left; margin: 20px;">
  <a href="sffi.php" style="font-size: 16px; background-color: #007bff; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none;">
    🔙 Retour à la supervision
  </a>
</div>
    <h2 style="text-align: center;">Historique du rendement de production</h2>
    <table>
        <thead>
            <tr>
                <th>Valeur</th>
                <th>Unité</th>
                <th>Horodatage</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['valeurr']) ?></td>
                        <td><?= htmlspecialchars($row['uniter']) ?></td>
                        <td><?= htmlspecialchars($row['horodatage']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="3">Aucune donnée trouvée.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
