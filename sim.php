<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "chaudiere");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Récupération des données
$pression = "--";
$niveau = "--";

$res1 = $conn->query("SELECT valeur FROM mesures WHERE capteur = 'capteur_pression' ORDER BY id DESC LIMIT 1");
if ($res1 && $res1->num_rows > 0) {
    $pression = $res1->fetch_assoc()['valeur'];
}

$res2 = $conn->query("SELECT valeur FROM niveau_eau WHERE capteur = 'capteur_niveau' ORDER BY id DESC LIMIT 1");
if ($res2 && $res2->num_rows > 0) {
    $niveau = $res2->fetch_assoc()['valeur'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supervision Chaudière</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background:rgba(245, 248, 248, 0.96);
        }

        .container {
            position: relative;
            width: 1030px; /* largeur exacte de ton image */
            height: 437px;  /* hauteur exacte de ton image */
            margin: 40px auto;
            border: 2px solid #ccc;
            background-image: url('im.png');
            background-size: cover;
            background-position: center;
        }

        .parametre {
            position: absolute;
            color: white;
            font-weight: bold;
            font-size: 24px;
            background-color: rgb(89, 91, 90);
            padding: 5px 10px;
            border-radius: 10px;
        }

        #pression {
            top: 50px;   /* position approximative sur le tuyau vapeur */
            left: 460px;
        }

        #niveau {
            top: 380px;  /* position approximative bas de la cuve */
            left: 750px;
        }
    </style>
</head>
<body>

<div class="container">
    <div id="pression" class="parametre">Pression : <?php echo $pression; ?> bar</div>
    <div id="niveau" class="parametre">Niveau : <?php echo $niveau; ?> %</div>
</div>

</body>
</html>
