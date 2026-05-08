<?php
// Connexion à la base
$conn = new mysqli("localhost", "root", "", "chaudiere1");
$result = $conn->query("SELECT horodatage, valeur5 FROM debit_vapeur WHERE capteur5='deb' ORDER BY horodatage ASC");

// Récupération des données dans des tableaux PHP
$dates = [];
$valeurs = [];
while ($row = $result->fetch_assoc()) {
    $dates[] = $row['horodatage'];
    $valeurs[] = $row['valeur5'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Graphique de debit</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div style="text-align: left; margin: 20px;">
  <a href="sffi.php" style="font-size: 16px; background-color: #007bff; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none;">
    🔙 Retour à la supervision
  </a>
</div>

<h2>Graphique de débit de vapeur</h2>
<canvas id="debitChart" width="800" height="400"></canvas>

<script>
  const ctx = document.getElementById('debitChart').getContext('2d');
  const debitChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?= json_encode($dates) ?>,
      datasets: [{
        label: 'Débit (kg/h)',
        data: <?= json_encode($valeurs) ?>,
        borderColor: 'rgba(75, 192, 192, 1)',
        tension: 0.2,
        fill: false
      }]
    },
    options: {
      scales: {
        x: { title: { display: true, text: 'Date' } },
        y: { title: { display: true, text: 'Valeur5 (kg/h)' }, beginAtZero: true }
      }
    }
  });
</script>

</body>
</html>