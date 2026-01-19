<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une Tâche</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <div class="container">
        <h1>✏️ Modifier la Tâche</h1>

        <form action="../public/index.php?action=update&id=<?php echo $tache['id_tache']; ?>" method="POST" class="task-form">
            <input type="text" name="titre" value="<?php echo htmlspecialchars($tache['titre']); ?>" required>
            <input type="text" name="description" value="<?php echo htmlspecialchars($tache['description']); ?>" required>
            <button type="submit">✅ Mettre à jour</button>
        </form>

        <p><a href="../public/index.php">🔙 Retour à la liste</a></p>
    </div>
</body>
</html>
