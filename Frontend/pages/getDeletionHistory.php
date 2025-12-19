<?php
include_once('../../Backend/controllers/employeController.php');

$controller = new EmployeController();
$deletions = $controller->getDeletionHistory(15); 

if (empty($deletions)) {
    echo '<div class="alert alert-info">Aucune suppression récente</div>';
} else {
    foreach ($deletions as $deletion) {
        $adminName = htmlspecialchars($deletion['admin_nom'] . ' ' . $deletion['admin_prenom']);
        $employeeName = htmlspecialchars($deletion['nom'] . ' ' . $deletion['prenom']);
        $time = date('d/m/Y H:i', strtotime($deletion['deleted_at']));
        
        echo '<div class="history-item">
                <small> Nom et prénom : ' . $adminName . '<br> a supprimé : ' . $employeeName . '</small>
                <small class="text-muted"> le : ' . $time . '</small>
              </div>';
    }
}
?>