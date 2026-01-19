<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Tâches</title>
    <link rel="stylesheet" href="../vue/css/styles.css">
</head>
<body>
    <div class="container">

        <h1>📝 Ma ToDo List</h1>

                <!-- Formulaire d'ajout -->
        <!-- Quand on remplit ce formulaire, ça envoie les infos à index.php?action=ajouter -->
        <!-- Les données sont envoyées en POST (pas visibles dans l'URL) -->
        <form action="../public/index.php?action=ajouter" method="POST" class="task-form">
            <!-- Champ pour écrire le titre de la nouvelle tâche -->
            <input type="text" name="titre" placeholder="Titre de la tâche" required>

            <!-- Champ pour écrire la description de la nouvelle tâche -->
            <input type="text" name="description" placeholder="Description" required>

            <!-- Bouton pour envoyer le formulaire et ajouter la tâche -->
            <button type="submit">➕ Ajouter</button>
        </form>

        <!-- Si la liste $taches n'est pas vide, on affiche toutes les tâches -->
        <?php if (!empty($taches)) : ?>
            <ul class="task-list">
                <!-- On parcourt chaque tâche avec une boucle -->
                <?php foreach ($taches as $tache) : ?>
                    <li class="task-item">
                        <div class="task-info">
                            <!-- On affiche le titre de la tâche (protégé avec htmlspecialchars) -->
                            <h3><?php echo htmlspecialchars($tache['titre']); ?></h3>

                            <!-- On affiche la description de la tâche -->
                            <p><?php echo htmlspecialchars($tache['description']); ?></p>

                            <!-- On affiche la date de création -->
                            <small>📅 Créée le : <?php echo htmlspecialchars($tache['date_creation']); ?></small>
                        </div>
                        <div class="task-actions">
                            <!-- Lien pour modifier cette tâche (envoie l'id dans l'URL) -->
                            <a href="../public/index.php?action=modifier&id=<?php echo $tache['id_tache']; ?>" class="btn-action edit-btn">🖊️ Modifier</a>

                            <!-- Lien pour supprimer cette tâche (confirmation demandée) -->
                            <a href="../public/index.php?action=supprimer&id=<?php echo $tache['id_tache']; ?>" onclick="return confirm('Confirmer la suppression ?');" class="btn-action delete-btn">🗑️ Supprimer</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>

        <!-- Si aucune tâche n'est trouvée, on affiche un message -->
        <?php else : ?>
            <p>Aucune tâche trouvée.</p>
        <?php endif; ?>


    </div>
</body>
</html>
       