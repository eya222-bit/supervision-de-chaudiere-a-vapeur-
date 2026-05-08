<?php
$conn = new mysqli("localhost", "root", "", "chaudiere");
$result = $conn->query("SELECT * FROM niveau_eau ORDER BY horodatage DESC");
?>

<h2>Historique - Niveau d'eau</h2>
<table border="1">
  <tr><th>Date</th><th>Valeur</th><th>Unité</th><th>Alerte</th></tr>
  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['horodatage'] ?></td>
      <td><?= $row['valeur'] ?></td>
      <td><?= $row['unite'] ?></td>
      <td><?= $row['alerte'] ?></td>
    </tr>
  <?php } ?>
</table>
