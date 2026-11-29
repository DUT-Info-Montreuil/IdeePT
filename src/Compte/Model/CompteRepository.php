<?php

require_once __DIR__ . '/../../Commun/BDD.php';
require_once __DIR__ . '/Compte.php';

class CompteRepository extends BDD
{
	public function findById(int $id): ?Compte {
		$requete = self::$pdo->prepare('SELECT * FROM Compte WHERE id_compte = :id');
		$requete->execute(['id' => $id]);
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);
		return $ligne === false ? null : self::versCompte($ligne);
	}

	public function findByMail(string $mail): ?Compte {
		$requete = self::$pdo->prepare('SELECT * FROM Compte WHERE mail = :mail');
		$requete->execute(['mail' => $mail]);
		$ligne = $requete->fetch(PDO::FETCH_ASSOC);
		return $ligne === false ? null : self::versCompte($ligne);
	}

	private static function versCompte(array $ligne): Compte {
		return new Compte((int) $ligne['id'], $ligne['pseudo'], $ligne['mail'], $ligne['mdp'], $ligne['role']);
	}
    
	public function inscrire(Compte $compte): void {
		$mdp = password_hash($utilisateur->getMDP(), PASSWORD_DEFAULT);
		$requete = self::$pdo->prepare('INSERT INTO Compte(pseudo, mail, mdp) VALUES (:pseudo, :mail, :mdp)');
		$requete->execute(['pseudo' => $utilisateur->getPseudo(),'mail' => $utilisateur->getMail(),'mdp' =>$mdp]);
	}

	public function modifier(int $id,string $pseudo,string $mail,string $mdp): void {
		$compteMail = $this->findByMail($mail);
		if ($compteMail !== null && $compteMail->getId() !== $id) {
			die('Cette adresse e-mail est déjà utilisée.');
		}
		$requete = self::$pdo->prepare('UPDATE Compte SET pseudo = :pseudo,mail = :mail,mdp = :mdp WHERE id_compte = :id');
		$requete->execute(['pseudo' => $pseudo,'mail' => $mail,'mdp' => password_hash($mdp, PASSWORD_DEFAULT),'id' => $id]);
	}

	public function supprimer(int $id): void {
		$requete = self::$pdo->prepare('DELETE FROM Compte WHERE id_compte = :id');
		$requete->execute(['id' => $id]);
	}

	public function findAll(): array {
		$requete = self::$pdo->query('SELECT id_compte, pseudo, mail, mdp, role FROM Compte ORDER BY pseudo');
		$comptes = [];
		while ($ligne = $requete->fetch(PDO::FETCH_ASSOC)) {
			$comptes[] = $this->versCompte($ligne);
		}
		return $comptes;
	}

	public function changerRole(int $id, int $role): void {
		$requete = self::$pdo->prepare('UPDATE Compte SET role = :role WHERE id_compte = :id');
		$requete->execute(['role' => $role,'id' => $id]);
	}
}
