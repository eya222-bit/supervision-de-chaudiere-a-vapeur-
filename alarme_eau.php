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

// Requête pour récupérer les alarmes
$sql = "SELECT * FROM niv_eau WHERE alerte != 'aucune' ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Historique des alarmes d'eau</title>
  <style>
    body { font-family: Arial; padding: 20px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    th { background-color: #f44336; color: white; }
    tr:nth-child(even) { background-color: #f9f9f9; }
    .alerte { color: red; font-weight: bold; }
  </style>
</head>
<body>
<div style="text-align: left; margin: 20px;">
  <a href="sffi.php" style="font-size: 16px; background-color: #007bff; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none;">
    🔙 Retour à la supervision
  </a>
</div>

<h2 style="text-align: center; margin-bottom: 20px;">
  🚨 Historique des alarmes d'eau 🚨
</h2>


  <table>
    <tr>
      <th>ID</th>
      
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
        
        echo "<td>".$row["valeur1"]."</td>";
        echo "<td>".$row["unite1"]."</td>";
        echo "<td class='alerte'>".$row["alerte"]."</td>";
        echo "<td>".$row["horodatage"]."</td>";
        echo "</tr>";
      }
    } else {
      echo "<tr><td colspan='6'>Aucune alarme enregistrée</td></tr>";
    }
    $conn->close();
    ?>
  </table>
  
  

</body>
</html>