<?php
require_once __DIR__ . '/../src/Idee/Controler/IdeeController.php';
require_once __DIR__ . '/../src/Accueil/Controler/AccueilController.php';
session_start();

$module = isset($_GET['module']) ? $_GET['module'] : 'idee';

if ($module=== 'idee') {
    $controler = new IdeeController(new IdeeRepository(), new IdeeView());
    $controler->afficher();
}
if ($module=== 'Accueil') {
    $controler = new AccueilController(new AccueilView());
    $controler->afficher();
}
else {
    echo 'Module inconnue';
}

