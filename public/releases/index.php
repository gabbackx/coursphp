<?php 
require_once '../../src/autoload.php';

$database = new Database();
$request = $database->getConnection()->query('SELECT * FROM releases');
$releases = $request->fetchAll();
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

    <?php include '../../template/navbar.php'; ?>
    <div class="container">
    <h1>Liste des releases</h1>

    <div class="btn">
        <a href="/releases/new.php">Créer une release</a>
    </div>
<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Titre</th>
            <th>Date de sortie</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($releases as $release) { ?>
        <tr>
            <td><?php echo $release['id'] ?></td>
            <td>
                <div class="cona">
                    <img src="<?php echo $release['thumbnailUrl']; ?>" alt="alb">
                    <?php echo $release['title']; ?>
                </div>
            </td>
            <td>
                <div>
                    <?php echo $release['releasedAt']; ?>
                </div>
            </td>


            <td>
                <div style="padding: 1rem;">
                    <a href="../releases/edit.php?id=<?php echo $release['id']; ?>">Modifier</a>
                    <a href="#">Supprimer</a>
                </div>
                
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</div>
</body>
</html>