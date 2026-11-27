<?php

require_once __DIR__ . '/../Modele/Modele.php';

class Controleur
{
    private $unModele;

    public function __construct()
    {
        $this->unModele = new Modele();
    }

    public function authentifier($email, $motDePasse){
        $email=trim($email);
        $utilisateur=$this->unModele
        ->selectUtilisateurByEmail($email);

        if ($utilisateur === false){
            return false;
        }

        if (!password_verify(
            $motDePasse,
            $utilisateur["mot_de_passe"]
        )){
            return false
        }

        unset($utilisateur["mot_de_passe"]);
        return $utilisateur;
    }


    public function selectAll_incidents()
    {
        return $this->unModele->selectAll_incidents();
    }

      public function selectAll_categories()
    {
        return $this->unModele->selectAll_categories();
    }
    
    public function insert_incident($tab){
    
        $titre = trim($tab['titre'] ?? '');
        $description = trim($tab['description'] ?? '');
        $priorite = $tab['priorite'];
        $categorie_id = (int) $tab['categorie_id'] ?? 0;
        $bloquant = (int) $tab['bloquant'] ?? 0;
        $erreur = [];

        if ($titre === ''){
            $erreur[] = "Veuillez remplir le champ titre";
        }
        if ($description === ''){
            $erreur[] = "Veuillez remplir le champ description";
        }
        if (!in_array($priorite, ['basse', 'normale', 'haute'], true)){
            $erreur[] = "La priorité est invalide";
        }
        if($categorie_id <= 0){
            $erreur[] = "La catégorie est obligatoire";
        }
        
        if ($erreur){
            return $erreur;
        }

        return $this->unModele->insert_incident(
            [
                'titre' => $titre,
                'description' => $description,
                'priorite' => $priorite,
                'categorie_id' => $categorie_id,
                'bloquant' => $bloquant
            ]);
    }

}
