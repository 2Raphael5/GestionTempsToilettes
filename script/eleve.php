<?php
declare(strict_type=1);
class Eleve{

    private string $nom
    {
        get{
            return $this->nom;
        }
        set(string $value)
        {
            $this->nom = $value;
        }
    }
    private string $prenom
    {
        get{
            return $this->prenom;
        }
        set(string $value)
        {
            $this->prenom = $value;
        }
    }
    private string $sexe
    {
        get{
            return $this->sexe;
        }
        set(string $value)
        {
            $this->sexe = $value;
        }
    }
    public function __construct(string $nom, string $prenom, string $sexe) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->sexe = $sexe;
    }
}