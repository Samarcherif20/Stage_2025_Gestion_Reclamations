<?php
include_once('../../Backend/controllers/reclamationController.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['idR'])) {
    $idR = $_POST['idR'];

    $controller = new ReclamationController();
    $description = $controller->getReclamationDescriptionById($idR);
    echo $description;
} else {
    echo "Réclamation non trouvée.";
}
?>
