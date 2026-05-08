<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "chaudiere";

// Connexion MySQL
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connexion échouée : " . $conn->connect_error);
}

// Requête SQL
$sql = "SELECT * FROM mesures ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Historique des mesures</title>
  <style>
    body { font-family: Arial; padding: 20px; background: #f4f4f4; }
    h2 { color: #333; }
    table { border-collapse: collapse; width: 100%; background: white; box-shadow: 0 0 10px #ccc; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    th { background-color: #2196F3; color: white; }
    tr:nth-child(even) { background-color: #f9f9f9; }
    .alerte { color: red; font-weight: bold; }
  </style>
</head>
<body>
  <h2>📊 Historique complet des mesures pression</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Capteur</th>
      <th>Valeur</th>
      <th>Unité</th>
      <th>Alerte</th>
      <th>Horodatage</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row["id"]."</td>";
        echo "<td>".$row["capteur"]."</td>";
        echo "<td>".$row["valeur"]."</td>";
        echo "<td>".$row["unite"]."</td>";
        
        // Mise en évidence si alarme
        if ($row["alerte"] != "aucune") {
          echo "<td class='alerte'>".$row["alerte"]."</td>";
        } else {
          echo "<td>".$row["alerte"]."</td>";
        }

        echo "<td>".$row["horodatage"]."</td>";
        echo "</tr>";
      }
    } else {
      echo "<tr><td colspan='6'>Aucune mesure enregistrée</td></tr>";
    }
    $conn->close();
    ?>
  </table>
</body>
</html>
