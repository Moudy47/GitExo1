<?php
// Récupération des informations envoyées par login.html
$login = $_POST['login'];
$password = $_POST['password'];

// On récupère le nom du serveur (utile pour construire l'URL de redirection)
$host = $_SERVER['HTTP_HOST'];
$uri = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');

// Vérification du login et mot de passe
if ($login === "admin" && $password === "azerty") {
    // Redirection vers profil.html
    header("Location: http://$host$uri/profil.html");
    exit();
} else {
    // Redirection vers index.html
    header("Location: http://$host$uri/index.html");
    exit();
}
?>
