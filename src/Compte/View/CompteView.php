<?php
require_once __DIR__ . '/../Model/Compte.php';
require_once __DIR__ . '/../../Commun/Xss.php';
require_once __DIR__ . '/../../Commun/Csrf.php';
require_once __DIR__ . '/../../Commun/Autorisation.php';

class CompteView
{

	private function debutHtml(string $titre): void {
?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<title><?= e($titre) ?></title>
</head>
<body>
	<main>
		<h1><?= e($titre) ?></h1>
<?php
	}

	private function finHtml(): void {
?>
	</main>
</body>
</html>
<?php
	}


	public function afficherFormulaireInscription(): void {
		$this->debutHtml('Inscription');
?>
		<form action="index.php?module=compte&route=inscrire" method="post" enctype="multipart/form-data">
			<input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
			<label for="pseudo">Pseudo</label>
			<input type="text" id="pseudo" name="pseudo"required>
			<label for="mail">Mail</label>
			<input type="text" id="mail" name="mail"required>
			<label for="mdp">Mot de passe</label>
			<input type="password" id="mdp" name="mdp"required>
			<button type="submit">Envoyer</button>
		</form>
		<a href="index.php?module=compte&amp;route=formulaire_connexion">Se connecter</a>
<?php
		$this->finHtml();
	}


	public function afficherFormulaireConnexion(): void {
		$this->debutHtml('Connexion');
?>
		<form action="index.php?module=compte&route=connecter" method="post" enctype="multipart/form-data">
			<input type="hidden" name="jeton" value="<?= e($_SESSION["jeton"]) ?>">
			<label for="pseudo">Pseudo</label>
			<input type="text" id="pseudo" name="pseudo"required>
			<label for="mail">Mail</label>
			<input type="text" id="mail" name="mail"required>
			<label for="mdp">Mot de passe</label>
			<input type="password" id="mdp" name="mdp"required>
 			<button type="submit">Envoyer</button>
		</form>
		<a href="index.php?module=compte&amp;route=formulaire_inscription">Créer un compte</a>
<?php
		$this->finHtml();
	}


    	public function afficherBoutonDeconnexion(): void {
?>
		<form action="index.php?module=compte&route=deconnecter" method="post">
        		<input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
        		<button type="submit">Deconnexion</button>
		</form>
<?php
	}


	public function afficherFormulaireModification(Compte $compte, String $pageRetour): void {
		$this->debutHtml('Modifier un compte');
?>
		<form action="index.php?module=compte&amp;route=modifier" method="post">
			<input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
			<input type="hidden" name="id" value="<?= $compte->getId() ?>">
			<label for="pseudo">Pseudo :</label>
			<input type="text" id="pseudo" name="pseudo" value="<?= e($compte->getPseudo()) ?>" required>
			<label for="mail">Mail :</label>
			<input type="text" id="mail" name="mail" value="<?= e($compte->getMail()) ?>" required>
			<label for="mdp">Nouveau mot de passe :</label>
			<input type="password" id="mot_de_passe" name="mdp">
			<button type="submit">Enregistrer</button>
		</form>
		<p><a href="index.php?module=compte&amp;route=<?= e($pageRetour) ?>">Retour</a></p>
<?php
		$this->finHtml();
	}


	public function afficherBoutonSupprimer(Compte $compte): void {
?>
		<form action="index.php?module=compte&amp;route=supprimer" method="post">
			<input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
			<input type="hidden" name="id" value="<?= $compte->getId() ?>">
			<button type="submit">Supprimer compte</button>
		</form>
<?php
	}


	public function afficherGestionRoles(array $comptes): void {
		$this->debutHtml('Gestion rôles');
		foreach ($comptes as $compte) {
?>
		<section>
			<h2><?= e($compte->getPseudo()) ?></h2>
			<p><?= e($compte->getMail()) ?></p>
			<p>Rôle actuel : <?= e($compte->getRole()) ?></p>
			<?php
				if ($compte->getId() === (int) $_SESSION['id_compte']) {
			?>
			<p>Vous ne pouvez pas modifier votre role role</p>
			<?php
				} else {
			?>
			<form method="post" action="index.php?module=compte&amp;route=changer_role">
				<input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
				<input type="hidden" name="id" value="<?= $compte->getId() ?>">
				<select name="role" required>
				<?php
					foreach ([0, 1] as $role) {
						$selectionne = $role === $compte->getRole() ? ' selected' : '';
				?>
				<option value="<?= e($role) ?>"<?= $selectionne ?>>
					<?= e($role) ?>
				</option>
				<?php
					}
				?>
				</select>
				<button type="submit">Changer rôle</button>
			</form>
			<?php
				}
			?>
		</section>
		<?php
			}
		?>
		<p><a href="index.php?module=iut&amp;route=liste">Retour à la liste</a></p>
<?php
		$this->finHtml();
	}
}
