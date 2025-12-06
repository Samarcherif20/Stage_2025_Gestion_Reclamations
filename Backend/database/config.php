<?php
class Connexion {
    public $pdo;

    function __construct() {
        $host = 'localhost';  
        $dbname = 'gestion_reclamations_'; 
        $username = 'root'; 
        $password = ''; 

        try {
            $this->pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //Configurer le mode de gestion des erreurs de PDO pour utiliser les exceptions
    
        } 
        catch (PDOException $e) {
            file_put_contents('error_log.txt', date('Y-m-d H:i:s') . " - " . $e->getMessage() . PHP_EOL, FILE_APPEND);// Enregistrement de l'erreur dans le fichier de log
            echo "Une erreur est survenue. Veuillez réessayer plus tard.";
        }
    }

    function __destruct() {
        $this->pdo = null; 
    }
}
?>
