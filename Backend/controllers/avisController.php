<?php
<<<<<<< HEAD
=======
session_start();
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
include_once(__DIR__ . '/../models/avis.php');
include_once(__DIR__ . '/../database/config.php');

class AvisController extends Connexion {

    function __construct() {
        parent::__construct();
    }
<<<<<<< HEAD
    
    public function getPaginatedAvis($offset, $limit) {
        $sql = "SELECT avis.idA, avis.idE, avis.avis AS contenu, avis.date_avis, 
                       employés.nom, employés.prenom 
                FROM avis 
                JOIN employés ON avis.idE = employés.idE 
                ORDER BY avis.date_avis DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getTotalAvisCount() {
        $sql = "SELECT COUNT(*) as total FROM avis";
        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

=======

    // ✅ Get all feedback
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    public function getAvis() {
        $sql = "SELECT avis.avis, avis.date_avis, employés.nom, employés.prenom 
                FROM avis 
                JOIN employés ON avis.idE = employés.idE 
                ORDER BY avis.date_avis DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $feedbacks = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $feedbacks[] = $row;
        }

        echo json_encode($feedbacks);
    }

<<<<<<< HEAD
    public function submitAvis() {
        session_start();
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["avis"])) {
=======
    // ✅ Submit feedback
    public function submitAvis() {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["avis"])) {
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            if (!isset($_SESSION["userId"])) {
                echo json_encode(["status" => "error", "message" => "Utilisateur non connecté."]);
                exit;
            }

            $idE = $_SESSION["userId"];
            $avis = trim($_POST["avis"]);

            if (!empty($avis)) {
                $sql = "INSERT INTO avis (idE, avis) VALUES (:idE, :avis)";
                $stmt = $this->pdo->prepare($sql);
                $stmt->bindParam(':idE', $idE);
                $stmt->bindParam(':avis', $avis);

                if ($stmt->execute()) {
                    echo json_encode(["status" => "success", "message" => "Avis enregistré."]);
                } else {
                    echo json_encode(["status" => "error", "message" => "Erreur lors de l'enregistrement."]);
                }
            } else {
                echo json_encode(["status" => "error", "message" => "Avis est vide."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Méthode de requête incorrecte ou avis non défini."]);
        }
    }
}

$avisController = new AvisController();
<<<<<<< HEAD
=======

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
if (isset($_GET["action"])) {
    if ($_GET["action"] == "getAvis") {
        $avisController->getAvis();
    } elseif ($_GET["action"] == "submitAvis") {
        $avisController->submitAvis();
    }
}
<<<<<<< HEAD
?>
=======
?>
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
