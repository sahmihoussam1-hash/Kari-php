<?php
class Client
{
    private string $nom;
    private string $prenom;
    private string $telephone;
    private ?int $id;
    private ?string $email;
    private ?string $ville;
    private ?string $datePermis;

    public function __construct(string $nom, string $prenom, string $telephone, ?int $id = null,
        ?string $email = null, ?string $ville = null, ?string $datePermis = null)
    {
        if (mb_strlen($nom) < 2 || mb_strlen($nom) > 40) {
            throw new InvalidArgumentException('Le nom doit contenir entre 2 et 40 caractères.');
        }
        if (mb_strlen($prenom) < 2 || mb_strlen($prenom) > 40) {
            throw new InvalidArgumentException('Le prénom doit contenir entre 2 et 40 caractères.');
        }
        if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
            throw new InvalidArgumentException('Le téléphone doit être au format 06XXXXXXXX.');
        }

        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->id = $id;
        $this->email = $email;
        $this->ville = $ville;
        $this->datePermis = $datePermis;
    }

    public function nomComplet(): string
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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function getDatePermis(): ?string
    {
        return $this->datePermis;
    }
}