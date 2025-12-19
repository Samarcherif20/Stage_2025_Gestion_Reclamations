<?php
include_once(__DIR__ . '/../database/config.php');
include_once(__DIR__ . '/../exceptions/customException.php');
include_once(__DIR__ . '/../models/reclamation.php');

class ReclamationController extends Connexion {

    public function __construct() {
        parent::__construct();
    }
<<<<<<< HEAD
    
    // Insère une nouvelle réclamation dans la base de données
    public function insert(Reclamation $reclamation) {
        try {
            
            $num_suivi = null;
            if ($reclamation->getAuteur() == null) {
                $num_suivi = str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
                $reclamation->setNumSuivi($num_suivi);
            }
    
            $query = "INSERT INTO réclamations (objet, description, priorite, auteur, etat, num_suivi) 
                     VALUES (?, ?, ?, ?, ?, ?)";
            
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare($query);
            
=======

    // Insérer une nouvelle réclamation
    public function insert(Reclamation $reclamation) {
        try {
            $query = "INSERT INTO réclamations (objet, description, priorite, auteur, etat) VALUES (?, ?, ?, ?, ?)";
            $res = $this->pdo->prepare($query);
        
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            $params = [
                $reclamation->getObjet(),
                $reclamation->getDescription(),
                $reclamation->getPriorite(),
                $reclamation->getAuteur(),
<<<<<<< HEAD
                $reclamation->getEtat() ?? 'En attente',
                $reclamation->getNumSuivi() 
            ];
    
            $result = $stmt->execute($params);
            
            if ($result) {
                $this->pdo->commit();
                return $reclamation->getAuteur() == null 
                    ? "Réclamation ajoutée avec succès. Numéro de suivi: ".$reclamation->getNumSuivi()
                    : "Réclamation ajoutée avec succès";
=======
                $reclamation->getEtat() ?? 'En attente'  // Valeur par défaut pour l'état
            ];
    
            $this->pdo->beginTransaction();
            $result = $res->execute($params);
        
            if ($result) {
                $this->pdo->commit();
                return "Réclamation ajoutée avec succès";
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            } else {
                $this->pdo->rollBack();
                return "Erreur lors de l'insertion de la réclamation";
            }
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return "Erreur: " . $e->getMessage();
        }
    }

<<<<<<< HEAD
    // Supprime une réclamation par son ID
=======
    // Supprimer une réclamation par ID
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    public function delete($idR) {
        try {
            $query = "DELETE FROM réclamations WHERE idR = ?";
            $res = $this->pdo->prepare($query);
    
            $this->pdo->beginTransaction();
            $result = $res->execute([(int)$idR]);
            $this->pdo->commit();
    
            if ($result) {
                return "Réclamation supprimée avec succès";
            } else {
                return "Erreur: Impossible de supprimer la réclamation";
            }
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return "Erreur: " . $e->getMessage();

        }
    }

<<<<<<< HEAD
    // Met à jour une réclamation existante
=======
    // Mettre à jour une réclamation
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    public function update(Reclamation $reclamation) {
        try {
            $query = "UPDATE réclamations SET objet = ?, description = ?, priorite = ?, etat = ?, date_modification = CURRENT_TIMESTAMP WHERE idR = ?";
            $res = $this->pdo->prepare($query);
    
            $params = [
                htmlspecialchars($reclamation->getObjet()),
                htmlspecialchars($reclamation->getDescription()),
                htmlspecialchars($reclamation->getPriorite()),
                htmlspecialchars($reclamation->getEtat()),
                $reclamation->getIdR()
            ];
    
            $this->pdo->beginTransaction();
            $result = $res->execute($params);
            $this->pdo->commit();
            if ($result) {
                return "Réclamation modifiée avec succès";  }
            else{
                return "Erreur lors de la mise à jour"; 
            }
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return "Erreur: " . $e->getMessage();
        }
    }

<<<<<<< HEAD
    // Liste toutes les réclamations avec pagination
    public function listAll($offset, $limit) {
        try {
            $query = "
                SELECT r.idR, r.objet, r.description, r.priorite, r.date, r.date_modification, 
                       r.auteur, r.etat, r.auteur_supprime,
                       CASE 
                         WHEN r.auteur_supprime = 1 THEN 'Employé supprimé'
                         ELSE COALESCE(e.nom, '') 
                       END AS auteur_nom,
                       CASE
                         WHEN r.auteur_supprime = 1 THEN ''
                         ELSE COALESCE(e.prenom, 'Anonyme')
                       END AS auteur_prenom
                FROM réclamations r
                LEFT JOIN employés e ON r.auteur = e.idE AND r.auteur_supprime = 0
                ORDER BY r.date DESC
                LIMIT :limit OFFSET :offset
            ";
            $res = $this->pdo->prepare($query);
            $res->bindParam(':limit', $limit, PDO::PARAM_INT);
            $res->bindParam(':offset', $offset, PDO::PARAM_INT);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return "Erreur: " . $e->getMessage();
        }
    }

    // Récupère une réclamation par son ID
=======
   // lister toutes les réclamations avec pagination
public function listAll($offset, $limit) {
    try {
        $query = "
            SELECT r.idR, r.objet, r.description, r.priorite, r.date, r.date_modification, r.auteur, r.etat, 
                   e.nom AS auteur_nom, e.prenom AS auteur_prenom
            FROM réclamations r
            LEFT JOIN employés e ON r.auteur = e.idE
            ORDER BY r.date DESC
            LIMIT :limit OFFSET :offset
        ";
        $res = $this->pdo->prepare($query);
        $res->bindParam(':limit', $limit, PDO::PARAM_INT);
        $res->bindParam(':offset', $offset, PDO::PARAM_INT);
        $res->execute();
        return $res->fetchAll();
    } catch (Exception $e) {
        return "Erreur: " . $e->getMessage();
    }
}


    // Otenir une réclamation par son ID
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    public function getReclamationById($idR) {
        try {
            $query = "SELECT * FROM réclamations WHERE idR = ?";
            $res = $this->pdo->prepare($query);
            $res->execute([(int)$idR]);
    
            if ($res->rowCount() > 0) {
                $row = $res->fetch();
                $reclamation = new Reclamation();
                $reclamation->setIdR($row['idR']);
                $reclamation->setObjet($row['objet']);
                $reclamation->setDescription($row['description']);
                $reclamation->setPriorite($row['priorite']);
                $reclamation->setDateCreation($row['date']);
                $reclamation->setAuteur($row['auteur']);
                $reclamation->setEtat($row['etat']);
                return $reclamation;
            }
            return null;
        } catch (Exception $e) {
            return "Erreur: " . $e->getMessage();
        }
    }

<<<<<<< HEAD
    // Récupère les réclamations par utilisateur avec pagination
    public function getReclamationByUser($userId, $offset, $limit) {
        try {
            $query = "
                SELECT r.idR, r.objet, r.description, r.priorite, r.date, r.date_modification, r.auteur, r.etat, 
                       e.nom AS auteur_nom, e.prenom AS auteur_prenom
                FROM réclamations r
                LEFT JOIN employés e ON r.auteur = e.idE
                WHERE r.auteur = :userId
                ORDER BY r.date DESC
                LIMIT :limit OFFSET :offset
            ";
            $res = $this->pdo->prepare($query);
            $res->bindParam(':userId', $userId, PDO::PARAM_INT);
            $res->bindParam(':limit', $limit, PDO::PARAM_INT);
            $res->bindParam(':offset', $offset, PDO::PARAM_INT);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return "Erreur: " . $e->getMessage();
        }
    }

    // Annule une réclamation en changeant son état
=======
    // Get reclamations by user with pagination
public function getReclamationByUser($userId, $offset, $limit) {
    try {
        $query = "
            SELECT r.idR, r.objet, r.description, r.priorite, r.date, r.date_modification, r.auteur, r.etat, 
                   e.nom AS auteur_nom, e.prenom AS auteur_prenom
            FROM réclamations r
            LEFT JOIN employés e ON r.auteur = e.idE
            WHERE r.auteur = $userId
            ORDER BY r.date DESC
            LIMIT $limit OFFSET $offset
        ";
        $res = $this->pdo->prepare($query);
        $res->execute();
        return $res->fetchAll();
    } catch (Exception $e) {
        return "Erreur: " . $e->getMessage();
    }
}



    // Annuler une réclamation
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    public function changeEtatToAnnulee($idR) {
        try {
            $query = "UPDATE réclamations SET etat = 'annulée' WHERE idR = ?";
            $res = $this->pdo->prepare($query);
            $res->execute([(int)$idR]);
            if ($res->rowCount() > 0) {
                return 'Réclamation annulée avec succès';
            } else {
                return 'Erreur lors de l\'annulation de la réclamation';
            }        
        } catch (Exception $e) {
            return 'Erreur: ' . $e->getMessage();
        }
    }

<<<<<<< HEAD
    // Compte le nombre total de réclamations
    public function getTotalReclamations() {
        try {
            $query = "SELECT COUNT(*) AS total FROM réclamations";
            $res = $this->pdo->query($query);
            return $res->fetch()['total'];
        } catch (Exception $e) {
            return 0;
        }
    }

    // Compte les réclamations clôturées
        public function getClosedReclamations() {
            try {
                $query = "SELECT COUNT(*) AS closed FROM réclamations WHERE etat='Clôturée'";
                $res = $this->pdo->query($query);
                return $res->fetch()['closed'];
            } catch (Exception $e) {
                return 0;
            }
        }
        

    // Compte les réclamations en attente
    public function getOngoingReclamations() {
        try {
            $query = "SELECT COUNT(*) AS ongoing FROM réclamations WHERE etat='En attente'";
            $res = $this->pdo->query($query);
            return $res->fetch()['ongoing'];
        } catch (Exception $e) {
            return 0;
        }
    }

    // Récupère les statistiques mensuelles des réclamations
=======
    // Nombre total de réclamations 
    public function getTotalReclamations($startDate = null, $endDate = null) {
        try {
            $query = "SELECT COUNT(*) AS total FROM réclamations";
            if ($startDate && $endDate) {
                $query .= " WHERE date BETWEEN ? AND ?";
            }
            $res = $this->pdo->prepare($query);
            $params = $startDate && $endDate ? [$startDate, $endDate] : [];
            $res->execute($params);
            return $res->fetch()['total'];
        } catch (Exception $e) {
            return 0;  
        }
    }

    // Obtenir le nombre de réclamations cloturées
    public function getClosedReclamations($startDate = null, $endDate = null) {
        try {
            $query = "SELECT COUNT(*) AS closed FROM réclamations WHERE etat='Clôturée'";
            if ($startDate && $endDate) {
                $query .= " AND date BETWEEN ? AND ?";
            }
            $res = $this->pdo->prepare($query);
            $params = $startDate && $endDate ? [$startDate, $endDate] : [];
            $res->execute($params);
            return $res->fetch()['closed'];
        } catch (Exception $e) {
            return 0;  
        }
    }

    // Obtenir le nombre de réclamations en attentes
    public function getOngoingReclamations($startDate = null, $endDate = null) {
        try {
            $query = "SELECT COUNT(*) AS ongoing FROM réclamations WHERE etat='En attente'";
            if ($startDate && $endDate) {
                $query .= " AND date BETWEEN ? AND ?";
            }
            $res = $this->pdo->prepare($query);
            $params = $startDate && $endDate ? [$startDate, $endDate] : [];
            $res->execute($params);
            return $res->fetch()['ongoing'];
        } catch (Exception $e) {
            return 0;  
        }
    }

    // Obtenir les réclamations mensuelles
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    public function getMonthlyReclamations() {
        try {
            $query = "
                SELECT DATE_FORMAT(date, '%Y-%m') AS month, COUNT(*) AS total 
                FROM réclamations 
                GROUP BY month 
                ORDER BY month ASC
            ";
            $res = $this->pdo->prepare($query);
            $res->execute();
            return $res->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return []; 
        }
    }

<<<<<<< HEAD
    // Récupère les réclamations quotidiennes par priorité
    public function getReclamationsByPriority() {
        try {
            $query = "SELECT priorite, COUNT(*) AS count 
                      FROM réclamations 
                      GROUP BY priorite";
            
            $res = $this->pdo->query($query);
            
            $reclamationsByPriority = [];
            while ($row = $res->fetch(PDO::FETCH_ASSOC)) {
                $reclamationsByPriority[$row['priorite']] = (int)$row['count'];
            }
            
=======
    // Obtenir les réclamations quotidiennes par priorité
    public function getDailyReclamationsByPriority($startDate = null, $endDate = null) {
        try {
            $query = "SELECT priorite, COUNT(*) AS count 
                      FROM réclamations 
                      WHERE DATE(date) = CURRENT_DATE
                      GROUP BY priorite";
        
            if ($startDate && $endDate) {
                $query = "SELECT priorite, COUNT(*) AS count 
                          FROM réclamations 
                          WHERE date BETWEEN ? AND ? 
                          GROUP BY priorite";
            }
        
            $res = $this->pdo->prepare($query);
            $params = $startDate && $endDate ? [$startDate . " 00:00:00", $endDate . " 23:59:59"] : [];
            $res->execute($params);
        
            $reclamationsByPriority = [];
        
            while ($row = $res->fetch(PDO::FETCH_ASSOC)) {
                $reclamationsByPriority[$row['priorite']] = (int)$row['count'];
            }
        
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            return $reclamationsByPriority;
        } catch (Exception $e) {
            return ['erreur' => $e->getMessage()];
        }
    }

<<<<<<< HEAD
    // Récupère la description d'une réclamation par son ID
=======
    // Obtenir la description d'une réclamation par son ID
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    public function getReclamationDescriptionById($idR) {
        try {
            $query = "SELECT description FROM réclamations WHERE idR = ?";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$idR]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['description'] : false;
        } catch (PDOException $e) {
            return "Erreur: " . $e->getMessage();
        }
    }

<<<<<<< HEAD
    // Compte les réclamations par utilisateur
=======
    // Obtenir le nombre de réclamations par utilisateur
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
    public function getReclamationCountByUser($userId) {
        try {
            $query = "SELECT COUNT(*) AS total FROM réclamations WHERE auteur = ?";
            $res = $this->pdo->prepare($query);
            $res->execute([$userId]);
            return $res->fetch()['total'];
        } catch (Exception $e) {
            return "Erreur: " . $e->getMessage();
        }
    }
<<<<<<< HEAD

    // Recherche des réclamations anonymes
    public function searchAnonymousReclamations($searchTerm) {
        try {
            $query = "SELECT * FROM réclamations 
                      WHERE auteur IS NULL 
                      AND (idR = ? OR objet LIKE ?)
                      ORDER BY date DESC
                      LIMIT 20";
            
            $stmt = $this->pdo->prepare($query);
            $searchParam = "%$searchTerm%";
            $stmt->execute([$searchTerm, $searchParam]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // Récupère une réclamation par son numéro de suivi
    public function getByTrackingNumber($trackingNum) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM réclamations WHERE num_suivi = ?");
            $stmt->execute([$trackingNum]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return "Erreur: " . $e->getMessage();;
        }
    }
}
?>
=======
}
?>
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
