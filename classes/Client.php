<?php
class Client
{
    public $nom;
    public $prenom;
    public $telephone;

    public function nomComplet()
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
