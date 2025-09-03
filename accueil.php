<?php
$prenom = $_POST['prenom'];
$nom = $_POST['nom']
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>
<body>

<h1>Bonjour <?php echo ($prenom . ' ' . $nom); ?> !</h1>

<p>Merci d'avoir renseigné vos informations.</p>

</body>
</html>
