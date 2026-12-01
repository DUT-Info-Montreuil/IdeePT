<?php

session_set_cookie_params([
	'lifetime' => 0,
	'path' => '/',
	'secure' => true,
	'httponly' => true,
	'samesite' => 'Lax',
]);

session_start();

require_once __DIR__ . '/../src/Commun/Csrf.php';
require_once __DIR__ . '/../src/Compte/Model/CompteRepository.php';
require_once __DIR__ . '/../src/Compte/View/CompteView.php';
require_once __DIR__ . '/../src/Compte/Controller/CompteController.php';
require_once __DIR__ . '/../src/Compte/CompteRouteur.php';

Csrf::jeton();

$module = isset($_GET['module']) ? $_GET['module'] : NULL;

if ($module === 'compte') {
	$compteRouteur = new CompteRouteur(new CompteController(new CompteRepository(), new CompteView()));
	$compteRouteur->router();
}
else {
	echo 'Module inconnue';
}

