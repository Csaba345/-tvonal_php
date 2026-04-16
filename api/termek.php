<?php 
    require_once __DIR__."/../ab.php";
    $allitas = $pdo->query('SELECT * FROM termek');
    $adatok = $allitas->fetchAll(PDO::FETCH_ASSOC);
    header("Content_Type: application/json");
    echo json_encode($adatok);
?>