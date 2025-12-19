<?php
include_once(__DIR__ . '/../models/employe.php');
include_once(__DIR__ . '/../database/config.php');

class EmployeController extends Connexion {

    function __construct() {
        parent::__construct();
    }

    // Insérer un nouvel employé
    public function insert(Employe $employe) {
        try {
            // Vérifier si l'email existe déjà dans la BD
            $checkEmail = "SELECT COUNT(*) FROM employés WHERE email = ?";
            $stmt = $this->pdo->prepare($checkEmail);
            $stmt->execute([htmlspecialchars($employe->getEmail())]);
            $emailExists = $stmt->fetchColumn();
    
            if ($emailExists > 0) {
                return "Erreur: l'Email déja existe ."; 
            }
    
            $query = "INSERT INTO employés (nom, prenom, telephone, email, date_affectation, fonction, mot_de_passe) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $res = $this->pdo->prepare($query);
            $params = array(
                htmlspecialchars($employe->getNom()),// htmlpspecialchars utiliser pour prévenir les attackes XXS
                htmlspecialchars($employe->getPrenom()),
                htmlspecialchars($employe->getTelephone()),
                htmlspecialchars($employe->getEmail()),
                htmlspecialchars($employe->getDateAffectation()),
                htmlspecialchars($employe->getFonction()),
                $employe->getMotDePasse() 
            );
    
            // Exécuter la requête dans une transaction
            $this->pdo->beginTransaction();
            $result = $res->execute($params);
            $this->pdo->commit(); // Valider la transaction
    
            if ($result) {
                return "Employé ajouté avec succés";  }
            else{
                return "Erreur lors de l'ajout"; 
            }
    
        } catch (Exception $e) {
            $this->pdo->rollBack(); // Annuler si une erreur survient
            return "Error: " . $e->getMessage(); 
        }
    }
<<<<<<< HEAD
     // supprimer un  employé (gardant les traces)
    public function delete($idE, $deletedBy) {
        try {
            $this->pdo->beginTransaction();
    
            // 1.changer l'etat a supprimé
            $updateReclamations = "UPDATE réclamations SET auteur_supprime = 1  WHERE auteur = ?";
            $stmt1 = $this->pdo->prepare($updateReclamations);
            $stmt1->execute([$idE]);
    
            // 2. suppression 
            $softDeleteEmployee = "UPDATE employés SET is_deleted = 1, deleted_by = ?, deleted_at = NOW() WHERE idE = ?";
            $stmt2 = $this->pdo->prepare($softDeleteEmployee);
            $stmt2->execute([$deletedBy, $idE]);
    
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Delete error: " . $e->getMessage());
            return false;
        }
    }
    public function softDelete($employeeId, $deletedBy) {
        try {
            $this->pdo->beginTransaction();
            
            $query = "UPDATE employés SET is_deleted = 1 ,deleted_by = ?,  deleted_at = NOW()  WHERE idE = ?";
            
            $stmt = $this->pdo->prepare($query);
            $result = $stmt->execute([$deletedBy, $employeeId]);
            
            $this->pdo->commit();
            return $result;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Soft delete error: " . $e->getMessage());
            return false;
=======
    
    // Supprimer un employé par ID
    public function delete($idE) {
        try {
            $query = "DELETE FROM employés WHERE idE = ?";
            $res = $this->pdo->prepare($query);
    
            $this->pdo->beginTransaction();
            $result = $res->execute(array((int)$idE));
            $this->pdo->commit();

            return $result;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return "Error: " . $e->getMessage(); 
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        }
    }

    // Mettre à jour les informations d'un employé
    function update(Employe $employe) {
        try {
            $query = "UPDATE employés SET nom = ?, prenom = ?, telephone = ?, email = ?, date_affectation = ?, fonction = ? WHERE idE = ?";
            $res = $this->pdo->prepare($query);

            $params = array(
                htmlspecialchars($employe->getNom()), 
                htmlspecialchars($employe->getPrenom()), 
                htmlspecialchars($employe->getTelephone()), 
                htmlspecialchars($employe->getEmail()), 
                htmlspecialchars($employe->getDateAffectation()), 
                htmlspecialchars($employe->getFonction()), 
                htmlspecialchars($employe->getIdE())
            );

            $this->pdo->beginTransaction();
            $result = $res->execute($params);
            $this->pdo->commit();
            if ($result) {
                return "Employé modifié avec succès";  }
            else{
                return "Erreur lors de la modification"; 
            }

        } catch (Exception $e) {
            $this->pdo->rollBack();
<<<<<<< HEAD
            return "Erreur: " . $e->getMessage(); 
        }
    }
    // get l'historique de suppression 
    public function getDeletionHistory($limit = 5) {
        try {
            $query = "SELECT e.idE, e.nom, e.prenom, e.deleted_at,
                     a.nom as admin_nom, a.prenom as admin_prenom
                     FROM employés e
                     JOIN employés a ON e.deleted_by = a.idE
                     WHERE e.is_deleted = 1
                     ORDER BY e.deleted_at DESC
                     LIMIT ?";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("erreur: " . $e->getMessage());
            return [];
        }
    }

   //afficher tous les employés
    public function listEmployees($offset, $limit) {
        try {
            $query = "
                SELECT e.*, 
                       CONCAT(a.nom, ' ', a.prenom) as deleted_by_name
                FROM employés e
                left JOIN employés a ON e.deleted_by = a.idE
                WHERE e.is_deleted = 0
                ORDER BY e.idE ASC
                LIMIT :limit OFFSET :offset
            ";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("erreur: " . $e->getMessage());
            return [];
=======
            return "Error: " . $e->getMessage(); 
        }
    }

    // Lister tous les employés
    public function listEmployees($offset, $limit) {
        try {
            $query = "
                SELECT *
                FROM employés
                ORDER BY idE ASC
                LIMIT $limit OFFSET $offset
            ";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return "Erreur : " . $e->getMessage();
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        }
    }
    

    // Obtenir les informations d'un employé par ID
    function getById($idE) {
        try {
            $query = "SELECT * FROM employés WHERE idE = ?";
            $res = $this->pdo->prepare($query);
<<<<<<< HEAD
            $res->execute([$idE]);
    
            $result = $res->fetch(PDO::FETCH_ASSOC);
            return $result ? $result : null;  
    
        } catch (Exception $e) {
            return "Une erreur est survenue lors de la récupération de l'employé.";
        }
    }
    

   // Obtenir les détails d'un employé par son ID utilisateur
    public function getEmployeeDetails($userId) {
        try {
            $sql = "SELECT idE, nom, prenom, email, telephone, fonction, date_affectation, login_count FROM employés WHERE idE = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId]);

            return $stmt->fetch();
=======
            $res->execute(array($idE));

            $result = $res->fetch(PDO::FETCH_ASSOC);
            if ($result) {
                return $result;
            } else {
                return "Aucun employé trouvé.";
            }
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
        } catch (Exception $e) {
            return "Erreur : " . $e->getMessage();
        }
    }

<<<<<<< HEAD
=======
   // Obtenir les détails d'un employé par son ID utilisateur
public function getEmployeeDetails($userId) {
    try {
        $sql = "SELECT idE, nom, prenom, email, telephone, fonction, date_affectation, login_count FROM employés WHERE idE = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);

        return $stmt->fetch();
    } catch (Exception $e) {
        return "Erreur : " . $e->getMessage();
    }
}

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014

    // Obtenir le nombre total d'employés
    public function getTotalEmployees() {
        try {
<<<<<<< HEAD
            $query = "SELECT COUNT(*) as total FROM employés WHERE is_deleted = 0";
=======
            $query = "SELECT COUNT(*) as total FROM employés";
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            $stmt = $this->pdo->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'];
        } catch (PDOException $e) {
            return "Erreur : " . $e->getMessage();
        }
    }
    

    // Obtenir les employés avec le plus de réclamations
<<<<<<< HEAD
    public function getTopEmployeesWithReclamations() {
        try {
            $sql = "SELECT e.idE, e.nom, e.prenom, COUNT(r.idR) AS reclamation_count
                    FROM employés e
                    JOIN réclamations r ON e.idE = r.auteur
                    GROUP BY e.idE
                    ORDER BY reclamation_count DESC
                    LIMIT 3";
            
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(); 
        } catch (Exception $e) {
            return "Erreur : " . $e->getMessage();
        }
=======
public function getTopEmployeesWithReclamations() {
    try {
        $sql = "SELECT e.idE, e.nom, e.prenom, COUNT(r.idR) AS reclamation_count
                FROM employés e
                JOIN réclamations r ON e.idE = r.auteur
                GROUP BY e.idE
                ORDER BY reclamation_count DESC
                LIMIT 3";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(); 
    } catch (Exception $e) {
        return "Erreur : " . $e->getMessage();
    }
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
}
}
?>
