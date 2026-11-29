<?php

class Autorisations{

	public static function peut(int $role ,string $module , string $action) : bool {

		$roles = [0,1,2];
		$modules = ['compte', 'idee'];
		$droit_admin = ['accueil','liste','detail','ajouter','modifier','supprimer','formulaire_modification','formulaire_ajout'];
		$droit_utilisateur = ['accueil','liste','detail','formulaire_modification'];

		if (!in_array($role, $roles, true)) {
			return false;
		}

		if (!in_array($module, $modules, true)) {
			return false;
		}

		if ($module === 'compte' && $action === 'roles'){
			return $role === 0;
		}

		if ($module === 'compte' && role === 0){
			return true;
		}

		if ($module === 'compte' && in_array($action, $droit_utilisateur, true)){
			return true;
		}

		return false;
	}

	public static function pageConnexion(int $role): string {
		if($role === 0) {
			return 'admin';
		} else if($role === 1) {
			return 'liste';
		} else {
			return 'accueil';
		}
	}
}
