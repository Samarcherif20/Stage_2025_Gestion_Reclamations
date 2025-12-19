<?php
include_once('../../Backend/database/config.php');
include_once('../../Backend/controllers/reclamationController.php');
include_once('../../Backend/controllers/avisController.php');

$successMessage = '';
$errorMessage = '';
$trackingStatus = '';
$showTracking = false;

$controller = new ReclamationController();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
        if (isset($_POST['tracking_number'])) {
            $num_suivi = $_POST['tracking_number'];
            $reclamation = $controller->getByTrackingNumber($num_suivi);
            
            if ($reclamation) {
                $trackingStatus = $reclamation['etat'];
                $showTracking = true;
            } else {
                $errorMessage = "Aucune réclamation trouvée avec ce numéro de suivi.";
                $showTracking = false;
            }
        } else {
            $reclamation = new Reclamation();
            $reclamation->setObjet($_POST['objet']);
            $reclamation->setDescription($_POST['description']);
            $reclamation->setPriorite($_POST['priorite']);
            $reclamation->setAuteur(null); 
            $reclamation->setEtat('En attente'); // Default state
            
            $result = $controller->insert($reclamation);
            
            if (strpos($result, 'Erreur') == false) {
                $successMessage = $result;
            } else {
                $errorMessage = $result;
            }
        }
}


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portail de Réclamation Anonyme</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/anonymeR.css">
    <script src="../js/script.js"></script>
</head>
<body>

    <div class="container">
        <div class="reclamation-portal">
            <div class="portal-header">
                <h1><i class="fas fa-comment-dots"></i> Portail de Réclamation Anonyme</h1>
                <p>Votre opinion compte - Exprimez-vous en toute confidentialité</p>
                <button class="track-toggle" id="trackToggle" title="Suivre une réclamation">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            
            <div class="portal-body">
                <?php if ($successMessage): ?>
                    <div class="message success-message">
                        <h3><i class="fas fa-check-circle"></i> Réclamation envoyée avec succès !</h3>
                        <p><?php echo htmlspecialchars($successMessage); ?></p>
                    </div> 
                <?php elseif ($errorMessage): ?>
                    <div class="message error-message">
                        <h3><i class="fas fa-exclamation-circle"></i> Erreur</h3>
                        <p><?php echo htmlspecialchars($errorMessage); ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if ($showTracking && isset($trackingStatus)): ?>
                    <div class="message info-message">
                        <h3><i class="fas fa-info-circle"></i> Statut de votre réclamation</h3>
                        <p>Numéro de suivi : <span class="tracking-number"><?= htmlspecialchars($num_suivi) ?></span></p>
                        <p>Le statut de votre réclamation : <span class="status-badge status-<?= str_replace(' ', '-', $trackingStatus) ?>"><?= $trackingStatus ?></span></p>
                    </div>
                <?php endif; ?>

                <form id="trackingForm" class="tracking-form <?= $showTracking ? 'active' : '' ?>" method="POST" action="#">
                <div class="form-group">
                    <label for="tracking_number">Votre numéro de suivi :</label>
                    <div class="input-with-button">
                        <input type="text" id="tracking_number" name="tracking_number" class="form-control" 
                            required placeholder="Entrez votre numéro de suivi..." 
                            value="<?= isset($num_suivi) ? htmlspecialchars($num_suivi) : '' ?>">
                        <button type="submit" class="track-btn">
                            <i class="fas fa-search"></i> Suivre
                        </button>
                    </div>
                </div>
</form>
                
                
                <div class="anonymous-badge">
                    <i class="fas fa-user-secret"></i>
                    <span>100% Anonyme - Aucune donnée personnelle collectée</span>
                </div>
                
                <form method="POST" action="#">
                    <div class="form-group">
                        <label for="objet">Objet de votre réclamation :</label>
                        <input type="text" id="objet" name="objet" class="form-control" required placeholder="Décrivez brièvement votre réclamation..." value="<?php echo isset($_POST['objet']) ? htmlspecialchars($_POST['objet']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Détails de la réclamation :</label>
                        <textarea id="description" name="description" class="form-control" required placeholder="Expliquez en détail votre réclamation..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Niveau de priorité :</label>
                        <div class="priority-grid">
                            <div class="priority-option high">
                                <input type="radio" id="high" name="priorite" value="Haute" required <?php echo (isset($_POST['priorite']) && $_POST['priorite'] === 'Haute') ? 'checked' : ''; ?>>
                                <label for="high">
                                    <span class="icon"><i class="fas fa-exclamation-triangle"></i></span>
                                    <span>Haute</span>
                                </label>
                            </div>
                            <div class="priority-option medium">
                                <input type="radio" id="medium" name="priorite" value="Moyenne" <?php echo (isset($_POST['priorite']) && $_POST['priorite'] === 'Moyenne') ? 'checked' : ''; ?>>
                                <label for="medium">
                                    <span class="icon"><i class="fas fa-exclamation-circle"></i></span>
                                    <span>Moyenne</span>
                                </label>
                            </div>
                            <div class="priority-option low">
                                <input type="radio" id="low" name="priorite" value="Basse" <?php echo (isset($_POST['priorite']) && $_POST['priorite'] === 'Basse') ? 'checked' : ''; ?>>
                                <label for="low">
                                    <span class="icon"><i class="fas fa-info-circle"></i></span>
                                    <span>Basse</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <span>Envoyer la réclamation</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>