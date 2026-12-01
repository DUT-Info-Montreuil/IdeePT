<?php
class Compte
{
    public function __construct(
        private int $id,
        private string $pseudo,
        private string $mail,
        private string $mdp,
        private int $role
    ) {}

    public function getId(): int { return $this->id; }
    public function getPseudo(): string { return $this->pseudo; }
    public function getMail(): string { return $this->mail; }
    public function getMDP(): string { return $this->mdp; }
    public function getRole(): int { return $this->role; }

}
