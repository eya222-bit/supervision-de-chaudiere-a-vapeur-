<?php
// Connexion à la base
$conn = new mysqli("localhost", "root", "", "chaudiere");
$result = $conn->query("SELECT horodatage, valeur FROM mesures WHERE capteur='pression' ORDER BY horodatage ASC");

// Récupération des données dans des tableaux PHP
$dates = [];
$valeurs = [];
while ($row = $result->fetch_assoc()) {
    $dates[] = $row['horodatage'];
    $valeurs[] = $row['valeur'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Graphique pression</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<h2>Graphique - Historique pression</h2>
<canvas id="debitChart" width="800" height="400"></canvas>

<script>
  const ctx = document.getElementById('debitChart').getContext('2d');
  const debitChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?= json_encode($dates) ?>,
      datasets: [{
        label: 'Débit (bar)',
        data: <?= json_encode($valeurs) ?>,
        borderColor: 'rgba(75, 192, 192, 1)',
        tension: 0.2,
        fill: false
      }]
    },
    options: {
      scales: {
        x: { title: { display: true, text: 'Date' } },
        y: { title: { display: true, text: 'Valeur (bar)' }, beginAtZero: true }
      }
    }
  });
</script>

</body>
</html>
