<?php
require_once __DIR__ . '/Controller/CompteController.php';

class CompteRouteur
{
	private CompteController $controller;

	public function __construct(CompteController $controller) {
		$this->controller = $controller;
	}
    
	public function router() : void {
		//$route = $_GET["route"] ?? "formulaire_inscription";
		$route = $_GET["route"] ?? "formulaire_connexion";

		if ($route === 'formulaire_connexion') {
			if ($_SERVER['REQUEST_METHOD'] === 'GET') {
				$this->controller->formulaireconnexion();
			}  else {
				http_response_code(405);
				echo 'Méthode non autorisée';
			}
		} elseif ($route === 'formulaire_inscription') {
			if ($_SERVER['REQUEST_METHOD'] === 'GET') {
				$this->controller->formulaireInscription();
			}  else {
				http_response_code(405);
				echo 'Méthode non autorisée';
			}
		} elseif ($route === 'inscrire') {
			if ($_SERVER['REQUEST_METHOD'] === 'POST') {
				$this->controller->inscrire();
			} else {
				http_response_code(405);
				echo 'Méthode non autorisée';
			}
		} elseif ($route === 'connecter') {
			if ($_SERVER['REQUEST_METHOD'] === 'POST') {
				$this->controller->connexion();
			} else {
				http_response_code(405);
				echo 'Méthode non autorisée';
			}
		} elseif ($route === 'formulaire_modification') {
			if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
				http_response_code(405);
				exit('Méthode non autorisée');
			}
			$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
			if ($id === false || $id === null || $id <= 0) {
				http_response_code(400);
				exit('Identifiant incorrect');
			}
			$this->controller->formulaireModification($id);
		} elseif ($route === 'modifier') {
			if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
				http_response_code(405);
				exit('Méthode non autorisée');
			}
			$this->controller->modifier();
		} elseif ($route === 'supprimer') {
			if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
				http_response_code(405);
				exit('Méthode non autorisée');
			}
			$this->controller->supprimer();
		} elseif ($route === 'deconnecter') {
			if ($_SERVER['REQUEST_METHOD'] === 'POST') {
				$this->controller->deconnecter();
			}
		}
		elseif ($route === 'bouton_deconnexion') {
			if ($_SERVER['REQUEST_METHOD'] === 'GET') {
				$this->controller->boutonDeconnexion();
			}  else {
				http_response_code(405);
				echo 'Méthode non autorisée';
			}
		} elseif ($route === 'gerer_roles') {
			if ($_SERVER['REQUEST_METHOD'] === 'GET') {
				$this->controller->gerer_roles();
			} else {
				http_response_code(405);
				die('Méthode non autorisée');
			}
		} elseif ($route === 'changer_role') {
			if ($_SERVER['REQUEST_METHOD'] === 'POST') {
				$this->controller->changer_role();
			} else {
				http_response_code(405);
				die('Méthode non autorisée');
			}
		} else {
			http_response_code(404);
			echo "Action inconnue";
		}
	}
}


