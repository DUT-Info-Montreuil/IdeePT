<?php

class Autorisations{

	public static function peut(int $role ,string $module , string $action) : bool {

		$roles = [1,2];
		$modules = ['compte', 'idee'];
		$droit_admin = ['admin','utilisateur','connexion','ajouter','modifier_son_compte','modifier_tout_compte','supprimer_son_compte','supprimer_tout_compte','mot_de_passe_oublie','gerer_role'];
		$droit_utilisateur = ['utilisateur','modifier_son_compte','supprimer_son_compte','mot_de_passe_oublie'];

		if (!in_array($role, $roles, true)) {
			return false;
		}

		if (!in_array($module, $modules, true)) {
			return false;
		}

		if ($module === 'compte' && $role === 1){
			return true;
		}

		if ($module === 'compte' && in_array($action, $droit_utilisateur, true)){
			return true;
		}

		return false;
	}

	public static function pageConnexion(int $role): string {
		if($role === 1) {
			return 'admin';
		} else if($role === 2) {
			return 'utilisateur';
		} else {
			return 'accueil';
		}
	}
}