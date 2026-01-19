<?php
// Je fais appel au contrôleur pour pouvoir l'utiliser dans ce fichier
require_once(__DIR__ . '/../controller/TacheController.php');

// Je crée un objet de mon contrôleur
$controller = new TacheController();

// Je regarde si une action est écrite dans l'URL, sinon je choisis "afficher" par défaut
$action = $_GET['action'] ?? 'afficher';

// Je regarde quelle action a été demandée
switch ($action) {

    case 'ajouter':
        // Si l'utilisateur veut ajouter une tâche
        $controller->ajouterTache();
        break;

    case 'supprimer':
        // Si l'utilisateur veut supprimer une tâche
        $controller->supprimerTache();
        break;

    case 'modifier':
        // Si l'utilisateur veut modifier une tâche (afficher le formulaire)
        $controller->modifierTache();
        break;

    case 'update':
        // Si l'utilisateur a validé la modification
        $controller->updateTache();
        break;

    default:
        // Par défaut, on affiche toutes les tâches
        $controller->afficherTaches();
        break;
}
?>
