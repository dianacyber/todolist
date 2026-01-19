<?php
// J'importe la connexion à la base de données
require_once(__DIR__ . '/../config/database.php');

// Je crée la classe Tache pour gérer toutes les actions liées aux tâches
class Tache {

    // Fonction qui récupère toutes les tâches
    public static function getAll() {
        $conn = Database::getConnection(); // Je me connecte à la base
        $sql = "SELECT * FROM TACHE ORDER BY date_creation DESC"; // Je prépare la requête pour tout récupérer
        $stmt = $conn->query($sql); // J'exécute la requête sans paramètres
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Je récupère tout sous forme de tableau
    }

    // Fonction pour ajouter une tâche
    public static function insert($titre, $description) {
        $conn = Database::getConnection(); // Connexion à la base
        $sql = "INSERT INTO TACHE (id_liste, titre, description, date_creation, date_echeance, id_statut, id_priorite)
                VALUES (2, :titre, :description, NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), 1, 1)";
        // Je prépare la requête avec des paramètres
        $stmt = $conn->prepare($sql);
        // Je lie les valeurs du formulaire avec les paramètres SQL
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':description', $description);
        $stmt->execute(); // J'exécute la requête pour ajouter la tâche
    }

    // Fonction pour supprimer une tâche avec son ID
    public static function delete($id_tache) {
        $conn = Database::getConnection(); // Connexion à la base
        $sql = "DELETE FROM TACHE WHERE id_tache = :id"; // Je prépare la requête
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id_tache, PDO::PARAM_INT); // Je lie l'ID à supprimer
        $stmt->execute(); // J'exécute la suppression
    }

    // Fonction pour récupérer une seule tâche (par ID)
    public static function getById($id_tache) {
        $conn = Database::getConnection(); // Connexion à la base
        $sql = "SELECT * FROM TACHE WHERE id_tache = :id"; // Requête pour une tâche précise
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id_tache, PDO::PARAM_INT); // Je précise l'ID
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC); // Je retourne la tâche trouvée
    }

    // Fonction pour mettre à jour une tâche existante
    public static function update($id_tache, $titre, $description) {
        $conn = Database::getConnection(); // Connexion à la base
        $sql = "UPDATE TACHE SET titre = :titre, description = :description WHERE id_tache = :id"; // Requête de mise à jour
        $stmt = $conn->prepare($sql);
        // Je lie les nouvelles valeurs au bon ID
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':id', $id_tache, PDO::PARAM_INT);
        $stmt->execute(); // J'exécute la modification
    }
}
?>
