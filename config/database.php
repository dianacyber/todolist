<?php
// http://localhost/todolist/public/index.php
// http://localhost/phpmyadmin/

// Je crée une classe Database pour gérer la connexion à ma base de données
class Database {

    // Les informations pour se connecter à la base
    private static $host = 'localhost';         // L'adresse du serveur (localhost = mon ordi)
    private static $dbname = 'todolist_db';     // Le nom de la base de données
    private static $username = 'root';          // Le nom d'utilisateur (par défaut dans XAMPP c’est "root")
    private static $password = '';              // Le mot de passe (vide par défaut dans XAMPP)
    private static $conn = null;                // La variable qui va contenir la connexion

    // Cette fonction permet de récupérer une connexion à la base
    public static function getConnection() {
        // Si aucune connexion n’a encore été faite
        if (self::$conn === null) {
            try {
                // Je prépare l'adresse de connexion
                $dsn = 'mysql:host=' . self::$host . ';dbname=' . self::$dbname . ';charset=utf8';

                // Je crée la connexion PDO avec les infos
                self::$conn = new PDO($dsn, self::$username, self::$password);

                // Je demande à PHP de me montrer les erreurs s’il y en a
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                // Si ça ne marche pas, j’affiche un message d’erreur
                die('Erreur de connexion à la base de données : ' . $e->getMessage());
            }
        }

        // Je retourne la connexion (pour l'utiliser ailleurs dans le site)
        return self::$conn;
    }
}
?>
