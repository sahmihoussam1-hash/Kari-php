<?php
class Client
{
    private string $nom;
    private string $prenom;
    private string $telephone;

    public function __construct($nom, $prenom, $telephone)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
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
