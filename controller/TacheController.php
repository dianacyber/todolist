<?php
// Je relie le modèle pour pouvoir utiliser les fonctions de la base
require_once(__DIR__ . '/../modele/Tache.php');

// Je crée ma classe TacheController pour gérer les actions du site
class TacheController {

    // Cette fonction affiche toutes les tâches
    public function afficherTaches() {
        $taches = Tache::getAll(); // Je récupère toutes les tâches dans la base
        require(__DIR__ . '/../vue/templates/taches.php'); // J'affiche la vue taches.php
    }

    // Cette fonction ajoute une tâche à la base
    public function ajouterTache() {
        // Je vérifie que les champs sont remplis
        if (!empty($_POST['titre']) && !empty($_POST['description'])) {
            Tache::insert($_POST['titre'], $_POST['description']); // J'appelle la fonction insert du modèle
        }
        header('Location: index.php'); // Je redirige vers la liste après ajout
        exit;
    }

    // Cette fonction supprime une tâche
    public function supprimerTache() {
        // Je vérifie qu’un ID est présent dans l’URL
        if (!empty($_GET['id'])) {
            Tache::delete($_GET['id']); // Je supprime la tâche avec cet ID
        }
        header('Location: index.php'); // Je reviens à la liste après suppression
        exit;
    }

    // Cette fonction affiche la page pour modifier une tâche
    public function modifierTache() {
        // Je vérifie que l’ID est bien passé dans l’URL
        if (!empty($_GET['id'])) {
            $tache = Tache::getById($_GET['id']); // Je récupère la tâche à modifier
            require(__DIR__ . '/../vue/templates/modifier.php'); // J'affiche la page modifier.php avec les infos
        }
    }

    // Cette fonction enregistre la tâche modifiée
    public function updateTache() {
        // Je vérifie que tous les champs sont remplis
        if (!empty($_POST['id']) && !empty($_POST['titre']) && !empty($_POST['description'])) {
            Tache::update($_POST['id'], $_POST['titre'], $_POST['description']); // Je mets à jour la tâche
        }
        header('Location: index.php'); // Je retourne à la liste après la mise à jour
        exit;
    }
}
?>
