<?php

require '../Databasa.php';
$database = new Database();
$connection = $database->connection;

$msg = 'Veuillez soumettre le formulaire.';
$isLegal = false;


if(isset($_GET['age'])) {
    $age = $_GET['age'];


    if(is_numeric($age)) {
        $msg = $age >= 18 ? 'Bienvenue' : 'Quitte le site, tu es mineur';
        $isLegal = $age >= 18;
    } else{
        $msg ='Il faut rentrer un nombre';
    }
}
    
    
    // if($age >= 18) {
    //     $msg = 'Vous êtes majeur';
    // } else {
    //     $msg = 'Vous êtes mineur';
    //     }
    // }




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Majeur</title>
</head>
<body>
    
<h1>Etes-vous majeur ?</h1>

<form action="" method="get">
    <label for="age">Votre âge:</label>
    <input type="number" name="age" id="age" required>
    <input type="submit" value="Tester">
</form>

<p><?php echo $msg; ?></p>

<?php if($isLegal) {?>
    <p>Envoie les sous</p>
<?php }?>




</body>
</html>



