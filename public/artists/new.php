<?php 

require_once '../../src/autoload.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   if (
    !isset($_POST['name'])
    || !isset($_POST['thumbnailUrl'])
    || !isset($_POST['description'])
   ) {
    die('Le formulaire est incomplet');
   }

   if (
    empty($_POST['name'])
    || empty($_POST['thumbnailUrl'])
    || empty($_POST['description'])
   ) {
    die('Tous les champs requis doivent être renseignés');
   }

   $request = (new Database())->getConnection()->prepare(
    'INSERT INTO artists (name, thumbnailUrl, description) VALUES (:name, :thumbnailUrl, :description)'
   );

   $request->execute([
    'name' => $_POST['name'],
    'thumbnailUrl' => $_POST['thumbnailUrl'],
    'description' => $_POST['description'],
   ]);

   header('Location: /artists/index.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artistes</title>
    <link rel="stylesheet" href="../styles/main.css">
</head>
<body>
    <h1>Créer un artiste</h1>

<form action="" method="post">
    <div class="forma">
        <label for="name">Nom</label>
        <input type="text" name="name" id="name" placeholder="Nom" required>
    </div>
    <div class="forma">
        <label for="thumbnailUrl">Lien de l'image</label>
        <input type="text" name="thumbnailUrl" id="thumbnailUrl" placeholder="Lien de l'image" required>
    </div>
    <div class="forma">
        <label for="description">Description</label>
        <input type="text" name="description" id="description" placeholder="Ici Description" required>
    </div> 
    <button type="submit">Créer</button>
</form>

</body>
</html>