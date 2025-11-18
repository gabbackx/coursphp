<?php

    require_once __DIR__ . '/../src/autoload.php';


?>

<nav id="main-navbar">
    <ul>
        <li>
            <a href="/">Accueil</a>
        </li>

        <li>
            <a href="/artists/index.php">Artists</a>
        </li>

        <li>
            <a href="/releases/index.php">Releases</a>
        </li>

        <li>
            <a href="/releases/show.php">Tracks</a>
        </li>

        <li style="margin-left: auto; font-weight:bolder;">
            <?php if ($isLoggedIn) { ?>
                </b><a href="/logout.php">Déconnexion</a>
                <?php } else { ?>
                <a href="/login.php">Se connecter</a>
            <?php } ?>
        </li>

    </ul>
</nav>