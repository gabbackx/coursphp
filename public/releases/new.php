<?php 

require_once '../../src/autoload.php';
$connection = (new Database())->getConnection();
$request1 = $connection->query('SELECT * FROM artists');
$artists = $request1->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   if (
    !isset($_POST['title'])
    || !isset($_POST['thumbnailUrl'])
    || !isset($_POST['releasedAt'])
    || !isset($_POST['artist_id'])
   ) {
    die('Le formulaire est incomplet');
   }

   if (
    empty($_POST['title'])
    || empty($_POST['thumbnailUrl'])
    || empty($_POST['releasedAt'])
    || empty($_POST['artist_id'])
   ) {
    die('Tous les champs requis doivent être renseignés');
   }

   $request = (new Database())->getConnection()->prepare(
    'INSERT INTO releases (title, thumbnailUrl, releasedAt, artist_id) VALUES (:title, :thumbnailUrl, :releasedAt, :artist_id)'
   );

   $request->execute([
    'title' => $_POST['title'],
    'thumbnailUrl' => $_POST['thumbnailUrl'],
    'releasedAt' => $_POST['releasedAt'],
    'artist_id' => $_POST['artist_id'],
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
    <title>Releases</title>
    <link rel="stylesheet" href="../styles/main.css">
</head>
<body>
    <h1>Créer une release</h1>

<form action="" method="post">
    <div class="forma">
        <label for="title">Titre</label>
        <input type="text" name="title" id="title" placeholder="Titre" required>
    </div>
    <div class="forma">
        <label for="thumbnailUrl">Lien de l'image</label>
        <input type="text" name="thumbnailUrl" id="thumbnailUrl" placeholder="Lien de l'image" required>
    </div>
    <div class="forma">
        <label for="artist_id">Nom de l'artiste</label>
        <select name="artist_id" id="artist_id">
            <option value="" selected disabled>Sélectionner un artiste</option>
            <?php foreach ($artists as $artist) { ?>
                <option value="<?php echo $artist['id']; ?>"><?php echo $artist['name']; ?></option>
            <?php } ?>
        </select>
        
    </div>
    <div class="forma">
        <label for="releasedAt">Date de sortie</label>
        <input type="date" name="releasedAt" id="releasedAt" placeholder="Ici Date de sortie" required>
    </div> 
    <button type="submit">Créer</button>
</form>

</body>
</html>