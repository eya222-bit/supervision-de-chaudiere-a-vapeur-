<?php
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "chaudiere1";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Échec de connexion : " . $conn->connect_error);
}

// Récupération de l'historique des défauts
$sql = "SELECT * FROM historique_defaut ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des défauts</title>
    <style>
        table {
            width: 70%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Historique des défauts</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Défaut</th>
            <th>Horodatage</th>
        </tr>
        <?php
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row["id"]."</td>";
        
        
        echo "<td>".$row["defaut"]."</td>";
        
        echo "<td>".$row["horodatage"]."</td>";
        echo "</tr>";
      }
    } else {
      echo "<tr><td colspan='6'>Aucun défaut enregistrée</td></tr>";
    }
    $conn->close();
    ?>
  </table>

  <div style="text-align: left; margin: 9px;">
  <a href="sffi.php" style="font-size: 16px; background-color: #007bff; color: white; padding: 6px 16px; border-radius: 8px; text-decoration: none;">
    🔙 Retour à la supervision
  </a>
  </div>
</body>
</html>
