<?php
require_once '../../src/autoload.php';

$database = new Database();
$request = $database->getConnection()->query('SELECT * FROM artists');
$artists = $request->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artists</title>
    <link rel="stylesheet" href="../styles/main.css">
</head>
<body>
<?php include '../../template/navbar.php'; ?>    

<div class="container">
    <h1>Liste des artistes</h1>

    <div class="btn">
        <a href="/artists/new.php">Créer un artiste</a>
    </div>
<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($artists as $artist) { ?>
        <tr>
            <td class="td1"><?php echo $artist['id'] ?></td>
            <td>
                <div class="cona">
                    <img src="<?php echo $artist['thumbnailUrl']; ?>" alt="alb">
                    <?php echo $artist['name']; ?>
                </div>
            </td>
            <td>
                <div class="cona">
                    <?php echo $artist['description']; ?>
                </div>
            </td>


            <td>
                <div class="cona" id="mod">
                    <a href="../artists/edit.php?id=<?php echo $artist['id']; ?>">Modifier</a><span></span><a href="#">Supprimer</a>
                </div>
                
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</div>



</body>
</html>