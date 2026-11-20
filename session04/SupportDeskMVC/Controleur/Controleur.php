<?php

require_once __DIR__ . '/../Modele/Modele.php';

class Controleur
{
    private $unModele;

    public function __construct()
    {
        $this->unModele = new Modele();
    }


    public function selectAll_incidents()
    {
        return $this->unModele->selectAll_incidents();
    }
    

}
