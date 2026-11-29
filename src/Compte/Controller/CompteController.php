<?php

require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';
require_once __DIR__ . '/../Model/CompteRepository.php';
require_once __DIR__ . '/../View/CompteView.php';

class CompteController
{
	public function __construct(private CompteRepository $repository, private CompteView $vue) {}

	private function exiger(string $module, string $action): void {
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
	}

	private function verifierPost(): void {
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			http_response_code(405);
 			exit;
		}
	}

	private function verifierCsrf(): void {
		if (!Csrf::verifier($_POST['jeton'] ?? null)) {
			http_response_code(403);
			exit('Jeton CSRF invalide');
		}
	}

	public function inscrire(): void {
		$this->verifierPost();
		$this->verifierCsrf();
     
		$pseudo = trim($_POST['pseudo'] ?? '');
		$mail = trim($_POST['mail'] ?? '');
		$mdp = trim($_POST['mdp'] ?? '');
		if ($pseudo == null ||$mail == null ||$mdp == null) {
			http_response_code(400);
			die('Données du formulaire incorrectes');
		}

		if ($this->repository->findByMail($mail) !== null) {
			die('adresse mail deja prise');
		}

		$this->repository->inscrire(new Compte(0,$pseudo,$mail, $mdp,1));

		header('Location: index.php?module=compte&route=formulaire_connexion');
		exit;
	}

	public function formulaireInscription(): void {
		$this->vue->afficherFormulaireInscription();
	}

	public function formulaireConnexion(){
		$this->vue->afficherFormulaireConnexion();
	}

	public function connexion(): void{
		$this->verifierPost();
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

	public function boutonDeconnexion(){
		$this->vue->afficherBoutonDeconnexion();
	}

	public function deconnecter() {
		$this->verifierPost();
		$this->verifierCsrf();
		$_SESSION = [];
		setcookie(session_name(), "", ["expires" => time() - 3600,"path" => "/","secure" => true,"httponly" => true,"samesite" => "Lax",]);
		session_destroy();
		header('Location: index.php?module=compte&route=formulaire_connexion');
		exit;
	}

	public function pageAccueil(): void {
		$compte = $this->exiger('compte', 'accueil');
		$this->vue->afficherPageAccueil($compte);
	}

	public function pageUtilisateur(): void {
		$compte = $this->exiger('compte', 'liste');
		$this->vue->afficherPageUtilisateur($compte);
	}

	public function pageAdmin(): void {
		$moi = $this->exiger('compte', 'admin');
		$this->vue->afficherPageAdmin($moi, $this->repository->findAll());
	}
    
	public function formulaireModification(int $id): void {
		$compte = $this->repository->findById($id);
		if ($compte === null) {
			http_response_code(404);
			exit('Compte introuvable');
		}
		$this->vue->afficherFormulaireModification($compte,Autorisations::pageConnexion($compte->getRole()));
	}

	public function modifier(): void {
		$this->verifierPost();
		$this->verifierCsrf();

		$id = filter_var($_POST['id'] ?? null,FILTER_VALIDATE_INT,['options' => ['min_range' => 1]]);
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
		$this->verifierPost();
		$this->verifierCsrf();

		$id = filter_var($_POST['id'] ?? null,FILTER_VALIDATE_INT,['options' => ['min_range' => 1]]);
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

	public function gerer_roles(): void {
		$compte = $this->exiger('compte', 'roles');
		$this->vue->afficherGestionRoles($compte,$this->repository->findAll());
	}

	public function changer_role(): void {
		$this->verifierPost();
		$this->verifierCsrf();

		$this->exiger('compte', 'roles');

		$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
		$compte = $this->repository->findById($idCompteAModifier);

		if ($id == null || $id <= 0) {
			http_response_code(400);
			die('Identifiant compte invalide');
		}
		if ($id === (int) $_SESSION['id_compte']) {
			http_response_code(403);
			die('Vous ne pouvez pas modifier votre role');
		}

		$nouveauRole = $_POST['role'] ?? '';
		$rolesAutorises = [0, 1];

		if ($role === false || $role === null || !in_array($nouveauRole, $rolesAutorises, true)) {
			http_response_code(400);
			die("Ce rôle n'existe pas");
		}

		$this->repository->changerRole($id, $nouveauRole);

		header('Location: index.php?module=compte&route=gerer_roles');
		exit;
	}
}
