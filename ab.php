<?php

    $pdo = new PDO("myql:host=localhost;dbname=piizahot; charest=utf8","root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION)

?>