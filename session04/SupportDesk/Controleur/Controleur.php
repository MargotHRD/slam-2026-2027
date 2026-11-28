<?php

require_once __DIR__ . '/../Modele/Modele.php';

class Controleur
{
    private $unModele;

    public function __construct()
    {
        $this->unModele = new Modele();
    }

    public function estConnecte()
    {
        return $this->unModele->estConnecte();
    }

    public function authentifier($email, $motDePasse)
    {
        $email = trim($email);

        if ($email === '' || $motDePasse === '') {
            return false;
        }

        $utilisateur = $this->unModele->selectUtilisateurByEmail($email);

        if ($utilisateur === false) {
            return false;
        }

        if (!password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            return false;
        }

        unset($utilisateur['mot_de_passe']);

        return $utilisateur;
    }

    public function selectAll_categories()
    {
        return $this->unModele->selectAll_categories();
    }

    public function selectAll_incidents($utilisateurId) //le contrôleur récupère l'ID de l'utilisateur en paramètre et le passe au modèle
    {
        return $this->unModele->selectAll_incidents($utilisateurId);
    }

    public function insert_incident($tab, $utilisateurId) // on ajoute l'ID de l'utilisateur en paramètre
    {
        $titre = trim($tab['titre'] ?? '');
        $description = trim($tab['description'] ?? '');
        $priorite = $tab['priorite'] ?? '';
        $categorieId = (int) ($tab['categorie_id'] ?? 0);
        $bloquant = isset($tab['bloquant']) ? 1 : 0;
        $erreurs = [];

        if ($titre === '') {
            $erreurs[] = 'Le titre est obligatoire.';
        }

        if ($description === '') {
            $erreurs[] = 'La description est obligatoire.';
        }

        if (!in_array($priorite, ['basse', 'normale', 'haute'], true)) {
            $erreurs[] = 'La priorité est invalide.';
        }

        if ($categorieId <= 0) {
            $erreurs[] = 'La catégorie est obligatoire.';
        }

        if ($erreurs) {
            return $erreurs;
        }

        $ok = $this->unModele->insert_incident(
        [
                'titre' => $titre,
                'description' => $description,
                'priorite' => $priorite,
                'categorie_id' => $categorieId,
                'bloquant' => $bloquant
            ]
            , $utilisateurId
        );

        return $ok ? [] : ['Ajout impossible.'];
    }
}
