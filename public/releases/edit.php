<?php 
require_once '../../src/autoload.php';

$releaseIdExists = Utils::verifyParams(['id'], inPost: false);
$releaseExists = false;

if ($releaseIdExists) {
    $connection = (new Database())->getConnection();
    $request = $connection->prepare('SELECT * FROM releases a WHERE a.id = :id');
    $request->execute(['id' => $_GET['id']]);

    $release = $request->fetch();

    $releaseExists = $release !== false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   if (
    !isset($_POST['title'])
    || !isset($_POST['thumbnailUrl'])
    || !isset($_POST['releasedAt'])
   ) {
    die('Le formulaire est incomplet');
   }

   if (
    empty($_POST['title'])
    || empty($_POST['thumbnailUrl'])
    || empty($_POST['releasedAt'])
   ) {
    die('Tous les champs requis doivent être renseignés');
   }

   $request = (new Database())->getConnection()->prepare(
    'UPDATE releases set title = :title, thumbnailUrl = :thumbnailUrl, releasedAt = :releasedAt WHERE id = :id'
   );

   $request->execute([
    'title' => $_POST['title'],
    'thumbnailUrl' => $_POST['thumbnailUrl'],
    'releasedAt' => $_POST['releasedAt'],
    'id' => $_GET['id'],
   ]);

   header('Location: /releases/index.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modification de la release</title>
    <link rel="stylesheet" href="../styles/main.css">
</head>
<body>

    <h1>Modifier une release</h1>

<form action="" method="post">
    <div class="forma">
        <label for="title">Titre</label>
        <input type="text" name="title" id="title" placeholder="Nom" value="<?php echo $release['title']; ?>" required>
    </div>
    <div class="forma">
        <label for="thumbnailUrl">Lien de l'image</label>
        <input type="text" name="thumbnailUrl" id="thumbnailUrl" placeholder="Lien de l'image" value="<?php echo $release['thumbnailUrl']; ?>" required>
    </div>
    <div class="forma">
        <label for="releasedAt">Date de sortie</label>
        <input type="text" name="releasedAt" id="releasedAt" placeholder="Ici Date de sortie" value="<?php echo $release['releasedAt']; ?>" required>
    </div> 
    <button type="submit">Modifier</button>
</form>

</body>
</html>