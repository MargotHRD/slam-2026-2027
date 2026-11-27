<?php

// Démarre ou reprend la session : permet de stocker l'utilisateur connecté entre les pages
session_start();

// Charge la classe Controleur une seule fois ; __DIR__ = dossier de ce fichier, chemin fiable
require_once __DIR__ . '/Controleur/Controleur.php';

// Crée l'objet contenant la logique de l'application (vérification des identifiants)
$controleur = new Controleur();
// Message d'erreur affiché à l'utilisateur, vide par défaut
$erreur = "";

// Ne traite la connexion que si le formulaire a été envoyé en POST (pas à l'affichage initial)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Appelle authentifier() avec l'email et le mot de passe saisis
    $utilisateur=$controleur->authentifier(
        // Champ "email" du formulaire ; chaîne vide si absent (évite une erreur "undefined index")
        $_POST['email'] ?? "",
        // Champ "mot_de_passe" du formulaire ; doit porter le même nom que dans le HTML
        $_POST['mot_de_passe'] ?? ""
    );

// Si l'authentification a réussi (authentifier() renvoie false en cas d'échec, supposé)
if ($utilisateur !== false) {
    // Change l'identifiant de session et supprime l'ancien (protection contre la fixation de session)
    session_regenerate_id(true);
    // Enregistre l'utilisateur dans la session pour les autres pages
    $_SESSION['utilisateur']=$utilisateur;

    // Redirige le navigateur vers la page principale
    header('Location: Index.php');

    // Arrête le script : indispensable après header() pour que le reste ne s'exécute pas
    exit;
}

// Ici, l'authentification a échoué : on définit le message d'erreur
$erreur = 'identifiants incorrects';
}

?>

<?php if ($erreur): ?>

    <p>

        <?= htmlspecialchars(

            $erreur,

            ENT_QUOTES,

            'UTF-8'

        ) ?>

    </p>

<?php endif; ?>



<form method="post" action="Connexion.php">

    <p>

        <label for="email">Email</label><br>

        <input

            type="email"

            id="email"

            name="email"

            required

        >

    </p>

   <p>

        <label for="mot_de_passe">

            Mot de passe

        </label><br>

        <input

            type="password"

            id="mot_de_passe"

            name="mot_de_passe"

            required

        >

    </p>



    <button type="submit">

        Se connecter

    </button>

</form>