<?php
require_once __DIR__ . '/../src/Idee/Controler/IdeeController.php';
session_start();

$module = isset($_GET['module']) ? $_GET['module'] : NULL;

if ($module=== 'idee') {
    $controler = new IdeeController(new IdeeRepository(), new IdeeView());
    $controler->afficher();
}
else {
    echo 'Module inconnue';
}

