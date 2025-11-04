<?php 
require_once '../../src/autoload.php';

$artistIdExists = isset($_GET['id']);
$artistExists = false;

if ($artistIdExists) {
    $connection = (new Database())->getConnection();
    $request = $connection->prepare('SELECT * FROM artists a WHERE a.id = :id');
    $request->execute(['id' => $_GET['id']]);

    $artist = $request->fetch();

    $artistExists = $artist !== false;
}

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
    'UPDATE artists set name = :name, thumbnailUrl = :thumbnailUrl, description = :description WHERE id = :id'
   );

   $request->execute([
    'name' => $_POST['name'],
    'thumbnailUrl' => $_POST['thumbnailUrl'],
    'description' => $_POST['description'],
    'id' => $_GET['id'],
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
    <title>Modification de l'artiste</title>
    <link rel="stylesheet" href="../styles/main.css">
</head>
<body>

    <h1>Modifier un artiste</h1>

<form action="" method="post">
    <div class="forma">
        <label for="name">Nom</label>
        <input type="text" name="name" id="name" placeholder="Nom" value="<?php echo $artist['name']; ?>" required>
    </div>
    <div class="forma">
        <label for="thumbnailUrl">Lien de l'image</label>
        <input type="text" name="thumbnailUrl" id="thumbnailUrl" placeholder="Lien de l'image" value="<?php echo $artist['thumbnailUrl']; ?>" required>
    </div>
    <div class="forma">
        <label for="description">Description</label>
        <input type="text" name="description" id="description" placeholder="Ici Description" value="<?php echo $artist['description']; ?>" required>
    </div> 
    <button type="submit">Modifier</button>
</form>

</body>
</html>