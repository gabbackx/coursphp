<?php
// if($_SERVER['REQUEST_METHOD'] === 'POST'){
//     if(isset($_POST['email']) && isset($_POST['password'])) {
//         if(!empty($_POST['email']) && !empty($_POST['password'])) {
//             if(filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
//                 //Traitement de données
//             }
//         }
//     }
// }

// Lié le document database au programme
require_once '../src/autoload.php';

// Verifier si on est bien en POST sinon il se passe rien 
if($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Utiliser dans fonctions inversées pour ne pas indenter
    if(!isset($_POST['email']) || !isset($_POST['password'])) {
        die('Le formulaire n\'est pas complet.');
    }

    // Tout doit être complétée
    if(empty($_POST['email']) || empty($_POST['password'])) {
        die('Toutes les actions doivent être complétées');
    }

    if(!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        die('L\'adresse email n\'est pas valide');

    }

    // Se connecter à la database 
    $database = new Database(); 
    $connection = $database->getConnection();

    // Est ce que l'utilisateur existe ?
    $request = $connection->prepare('SELECT id FROM users u WHERE u.email = :email');
    $request->execute(['email' => $_POST['email']]);

    if($request->fetch() !== false) {
        die('L\'utilisateur existe déjà');
    }

    // Hash du mdp 
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insertion de l'utilisateur dans la base de donnée 
    $request = $connection->prepare('INSERT INTO users(email, password) VALUES(:email, :password)');
    $request->execute([
        'email' => $_POST['email'],
        'password' => $password, // $_POST['password'], plus besoin de $ parce qu'on a hash à la place
    ]);

    // die('Vous êtes bien inscrit');
    header('Location: /');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
   
<form action="" method="post">
    <div>
        <label for="email">Adresse email</label>
        <input type="email" name="email" id="email" placeholder="Adresse email" required>
    </div>

    <div>
        <label for="password">Mot de passe</label>
        <input type="password" name="password" id="password" placeholder="Mot de passe" required>
    </div>

    <button type="submit">S'incrire</button>
</form>


</body>
</html>