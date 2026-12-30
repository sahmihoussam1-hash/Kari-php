<?php
class Client
{
    private string $nom;
    private string $prenom;
    private string $telephone;

    public function __construct($nom, $prenom, $telephone)
    {
        if (mb_strlen($nom) < 2 || mb_strlen($nom) > 40) {
            throw new InvalidArgumentException('Le nom doit etre contenir entre 2 et 40 caractères.');
        }
        $this->nom = $nom;
        if (mb_strlen($prenom) < 2 || mb_strlen($prenom) > 40) {
            throw new InvalidArgumentException('Le nom doit contenir entre 2 et 40 caractères.');
        }
        $this->prenom = $prenom;
        if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
            throw new InvalidArgumentException('Le téléphone doit etre au format 06xxxxxxxx.');
        }
        $this->telephone = $telephone;
    }

    public function nomComplet()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }
    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }
}
