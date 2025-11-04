<?php

require_once '../src/autoload.php';


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="/styles/main.css">
</head>
<body>
     <?php include '../template/navbar.php'; ?>
<h1>Vous êtes <?php echo $isLoggedIn ? 'connecté' : 'déconnecté'; ?>.</h1>
</body>
</html>