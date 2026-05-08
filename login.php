<?php
session_start();

// Identifiants fixes
$utilisateur_valide = "operateur";
$mot_de_passe_valide = "chaudiere44";

// Lire les valeurs du formulaire
$utilisateur = $_POST['nom'] ?? '';
$mot_de_passe = $_POST['mot_de_passe'] ?? '';

if ($utilisateur !== $utilisateur_valide) {
    echo "Nom incorrect<br>";
}
if ($mot_de_passe !== $mot_de_passe_valide) {
    echo "Mot de passe incorrect<br>";
}

if ($utilisateur === $utilisateur_valide && $mot_de_passe === $mot_de_passe_valide) {
    $_SESSION['auth'] = true;
    header("Location: sffi.php");
    exit();
} else {
    echo "Nom d'utilisateur ou mot de passe incorrect.";
}
?>
