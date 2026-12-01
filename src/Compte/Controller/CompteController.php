<?php

require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../Model/CompteRepository.php';
require_once __DIR__ . '/../View/CompteView.php';

class CompteController
{
	public function __construct(private CompteRepository $repository, private CompteView $vue) {}

	private function exiger(string $module, string $action): Compte {
		$id = $_SESSION["id_compte"] ?? null;
		if (!isset($id)) {
			http_response_code(401);
			die('Authentification requise');
		}

		$compte = $this->repository->findById($id);
		if ($compte === null) {
			http_response_code(401);
			die('Authentification requise');
		}

		if (!Autorisations::peut($compte->getRole(),$module,$action)) {
			http_response_code(403);
			die('Accès refusé');
		}
		return $compte;
	}

	private function verifierCsrf(): void {
		if (!Csrf::verifier($_POST['jeton'] ?? null)) {
			http_response_code(403);
			exit('Jeton CSRF invalide');
		}
	}

	public function formulaireInscription(): void {
		$this->vue->afficherFormulaireInscription();
	}

	public function formulaireConnexion(){
		$this->vue->afficherFormulaireConnexion();
	}

	public function formulaireMotDePasseOublie(): void {
		$this->vue->afficherFormulaireMotDePasseOublie();
	}

	public function formulaireModification(int $id): void {
		$compte = $this->repository->findById($id);
		if ($compte === null) {
			http_response_code(404);
			die('Compte introuvable');
		}
		$this->vue->afficherFormulaireModification($compte,Autorisations::pageConnexion($compte->getRole()));
	}

	public function gerer_roles(): void {
		$compte = $this->exiger('compte', 'roles');
		$this->vue->afficherGestionRoles($this->repository->findAll());
	}

	public function pageAccueil(): void {
		$this->vue->afficherPageAccueil();
	}

	public function pageUtilisateur(): void {
		$compte = $this->exiger('compte', 'utilisateur');
		$this->vue->afficherPageUtilisateur($compte);
	}

	public function pageAdmin(): void {
		$compte = $this->exiger('compte', 'admin');
		$this->vue->afficherPageAdmin($compte);
	}




	public function inscrire(): void {
		$this->verifierCsrf();
     
		$pseudo = trim($_POST['pseudo'] ?? '');
		$mail = trim($_POST['mail'] ?? '');
		$mdp = trim($_POST['mdp'] ?? '');
		if ($pseudo == null ||$mail == null ||$mdp == null) {
			http_response_code(400);
			die('Données du formulaire incorrectes');
		}

		if ($this->repository->findByPseudo($pseudo) !== null) {
			die('Pseudo déjà pris');
		}

		if ($this->repository->findByMail($mail) !== null) {
			die('Adresse mail déjà prise');
		}

		$this->repository->inscrire(new Compte(0,$pseudo,$mail, $mdp,2));

		header('Location: index.php?module=compte&route=formulaire_connexion');
		exit;
	}

	public function connexion(): void{
		$this->verifierCsrf();

		$mail = trim($_POST['mail'] ?? '');
		$mdp = trim($_POST['mdp'] ?? '');
		$compte = $this->repository->findByMail($mail);

		if($compte === null || !password_verify($mdp,$compte->getMDP())){
			die("Identifiant ou mot de passe incorrect");
		}

		session_regenerate_id(true);
		$_SESSION["id_compte"]= $compte->getId();
		header('Location: index.php?module=compte&route='.Autorisations::pageConnexion($compte->getRole()));
		exit;
	}

	public function deconnecter() {
		$_SESSION = [];
		setcookie(session_name(), "", ["expires" => time() - 3600,"path" => "/","secure" => true,"httponly" => true,"samesite" => "Lax",]);
		session_destroy();
		header('Location: index.php?module=compte&route=formulaire_connexion');
		exit;
	}

	public function motDePasseOublie() {
		$this->verifierCsrf();
		$mail = trim($_POST['mail'] ?? '');
	}

	public function modifier(): void {
		$this->verifierCsrf();

		$idSession = $_SESSION["id_compte"] ?? null;
		$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

		if ($idSession === $id) {
			$this->exiger('compte', 'modifier_son_compte');
		}
		else {
			$this->exiger('compte', 'modifier_tout_compte');
		}


		$pseudo = trim($_POST['pseudo'] ?? '');
		$mail = trim($_POST['mail'] ?? '');
		$mdp = $_POST['mdp'] ?? '';

		if ($id == null || $pseudo == null || $mail == null) {
			http_response_code(400);exit('Données invalides');
		}

		$compte = $this->repository->findById($id);

		if ($compte == null) {
			http_response_code(404);
			exit('Compte introuvable');
		}

		$this->repository->modifier($id,$pseudo,$mail,$mdp);
		header('Location: index.php?module=compte&route='.Autorisations::pageConnexion($compte->getRole()));
		exit;
	}

	public function supprimer(): void {
		$this->verifierCsrf();

		$idSession = $_SESSION["id_compte"] ?? null;
		$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

		if ($idSession === $id) {
			$this->exiger('compte', 'supprimer_son_compte');
		}
		else {
			$this->exiger('compte', 'supprimer_tout_compte');
		}

		$compte = $this->repository->findById($id);

		if ($id === false) {
			http_response_code(400);
			exit('Identifiant invalide');
		}

		if ($compte === null) {
			http_response_code(404);
			exit('Compte introuvable');
		}
		$this->repository->supprimer($id);
		header('Location: index.php?module=compte&route=formulaire_connexion');
		exit;
	}

	public function changer_role(): void {
		$this->verifierCsrf();

		$this->exiger('compte', 'gerer_role');

		$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
		$compte = $this->repository->findById($id);

		if ($id == null || $id <= 0) {
			http_response_code(400);
			die('Identifiant compte invalide');
		}
		if ($id === (int) $_SESSION['id_compte']) {
			http_response_code(403);
			die('Vous ne pouvez pas modifier votre role');
		}

		$role = filter_input(INPUT_POST, 'role', FILTER_VALIDATE_INT);
		$rolesAutorises = [1, 2];

		if ($role === false || $role === null || !in_array($role, $rolesAutorises, true)) {
			http_response_code(400);
			die("Ce rôle n'existe pas");
		}

		$this->repository->changerRole($id, $role);

		header('Location: index.php?module=compte&route=gerer_roles');
		exit;
	}
	
}
