<?php
declare(strict_type=1);
class Classe{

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
    private array $listEleve
    {
        get{
            return $this->listEleve;
        }
        set(array $value)
        {
            $this->listEleve = $value;
        }
    }

    public function __construct(string $nom, string $listEleve) {
        $this->nom = $nom;
        $this->listEleve = $listEleve;
    }
}