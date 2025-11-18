<?php

require_once '../../src/autoload.php';

$releaseIdExists = Utils::verifyParams(['id'], inPost: false);
$releaseExists = false;

$connection = (new Database())->getConnection();
$releaseManager = new ReleaseManager($connection);
$trackManager = new TrackManager($connection);

if($releaseIdExists) {
    $release = $releaseManager->$find($_GET['id']);
    $releaseExists = $release !==false;
}

if($releaseExists) {
    $tracks =$trackManager->findByRelease($_GET['release_id']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show</title>
    <link rel="stylesheet" href="../styles/main.css">
</head>
<body>
<?php include '../../template/navbar.php';    ?>

<div>
    
</div>

    
</body>
</html>