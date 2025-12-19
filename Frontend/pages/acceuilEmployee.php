<?php
session_start();
include_once('../../Backend/database/config.php');
include_once('../../Backend/controllers/reclamationController.php');
include_once('../../Backend/controllers/avisController.php');

if (!isset($_SESSION['userId'])) {
    header("Location: loginEmploye.php");
    exit();
}

$controller = new ReclamationController();
$userId = $_SESSION['userId'];

// First get the count of reclamations
$userReclamationCount = $controller->getReclamationCountByUser($userId);

$page = isset($_GET['page']) ? intval($_GET['page']) : 1; // Current page
$limit = 6; // Number of reclamations per page
$offset = ($page - 1) * $limit; // Calculate starting position
$totalPages = ceil($userReclamationCount / $limit);

// Then get the paginated reclamations
$reclamations = $controller->getReclamationByUser($userId, $offset, $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiwi Softwares - Réclamations</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link href="../css/Employee.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="body">

<!-- Barre latérale de navigation -->
<div class="sidebar">
    <div class="logo">
        <img src="../images/LOGO.png" alt="Logo">  
    </div> 

    <!-- Lien vers la page d'accueil des réclamations -->
    <a href="acceuilEmployee.php" id="reclamationLink">
        <i class="fas fa-exclamation-circle"></i>  Réclamations
    </a>

    <!-- Lien vers la page de profil de l'employé -->
    <a href="profileEmployee.php" id="profileLink">
        <i class="fas fa-user"></i> Profil
    </a>
    
    <!-- Lien pour la déconnexion -->
    <a href="javascript:void(0);" onclick="confirmLogout()">
        <i class="fas fa-sign-out-alt"></i> Déconnexion
    </a>
</div>

<div class="main">
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Vos Réclamations</h2>  
            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addReclamationModal">
                <i class="fas fa-plus"></i> Nouvelle Réclamation
            </button>
        </div>

        <!-- Icône indiquant le nombre total de réclamations -->
        <div class="total-icon">
            <i class="fas fa-exclamation-triangle"></i>
            <div class="reclamation-count" title="Total de vos réclamations">
                <?php echo $userReclamationCount; ?>
            </div>

        <!-- Chat Button -->
            <button id="chatBtn">
                <i class="fas fa-comments"></i> 
            </button>
        </div>
        <!-- Chat Box -->
        <div id="chatBox" class="chat-container">
            <div id="chatHeader">
                <span>votre avis</span>
                <button id="closeChat">X</button>
            </div>
            <div id="chatMessages"></div>
            <textarea id="chatInput" placeholder="Écrivez votre avis..." required ></textarea>
            <button id="sendChat">Envoyer</button>
        </div>


        <!-- Formulaire de recherche et boutons radio pour filtrer les réclamations -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="search-container mb-3">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control search-input" placeholder="Rechercher par objet, date ou état...">
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="searchCriteria" id="searchObjet" value="objet" checked>
                        <label class="form-check-label" for="searchObjet"><i class="fas fa-book"></i> Objet</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="searchCriteria" id="searchDate" value="date">
                        <label class="form-check-label" for="searchDate"><i class="fas fa-calendar-alt"></i> Date</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="searchCriteria" id="searchEtat" value="etat">
                        <label class="form-check-label" for="searchEtat"><i class="fas fa-info-circle"></i> État</label>
                    </div>
                </div>
            </div>
        </div>
        <?php if (is_array($reclamations) && !empty($reclamations)) { ?>
            <div class="results-container">
                <table id="reclamationTable" class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Objet</th>
                            <th>Priorité</th>
                            <th>Description</th>
                            <th>Date Création</th>
                            <th>Date Modification</th>
                            <th>État</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($reclamations as $reclamation) {
                            // Vérifier si l'état est 'Annulée' pour désactiver les actions
                            $isAnnulee = ($reclamation['etat'] == 'Annulée') ? 'disabled-row' : '';
                            $etatClass = strtolower(str_replace('é', 'e', $reclamation['etat']));
                            $etatClass = str_replace(' ', '-', $etatClass);
                            $prioriteClass = strtolower($reclamation['priorite']);
                            
                            echo "<tr class='{$isAnnulee}'>
                                <td>{$reclamation['objet']}</td>
                                <td>
                                    <span class='priority-badge priority-{$prioriteClass}'>
                                        {$reclamation['priorite']}
                                    </span>
                                </td>
                                <td>
                                    <div class='description-container'>{$reclamation['description']}</div>
                                    <span class='read-more' onclick='toggleDescription(this)'>.....Lire plus</span>
                                </td>
                                <td>{$reclamation['date']}</td>
                                <td>{$reclamation['date_modification']}</td>
                                <td>
                                    <span class='status-badge status-{$etatClass}'>
                                        {$reclamation['etat']}
                                    </span>
                                </td>
                                <td>";
                            
                            if ($reclamation['etat'] != 'Annulée' && $reclamation['etat'] != 'Clôturée') {
                                echo "<a class='btn btn-warning btn-sm' href='../../Backend/réclamations/edit.php?idR={$reclamation['idR']}'>
                                        <i class='fas fa-edit'></i>
                                      </a>";
                                echo "<a class='btn btn-danger btn-sm' href='../../Backend/réclamations/delete.php?idR={$reclamation['idR']}' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cette réclamation ?\");'>
                                        <i class='fas fa-trash-alt'></i>
                                      </a>";
                            } else {
                                echo "<button class='btn btn-warning btn-sm' disabled>
                                        <i class='fas fa-edit'></i>
                                      </button>";
                                echo "<button class='btn btn-danger btn-sm' disabled>
                                        <i class='fas fa-trash-alt'></i>
                                      </button>";
                            }
                            
                            echo "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <?php if ($totalPages > 1): ?>
            <div id="paginationContainer" class="container ">
                <nav aria-label="Navigation des employés">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page - 1 ?>" aria-label="Précédent">
                                    <span aria-hidden="true">&laquo;</span>
                                    <span class="visually-hidden">Précédent</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page + 1 ?>" aria-label="Suivant">
                                    <span aria-hidden="true">&raquo;</span>
                                    <span class="visually-hidden">Suivant</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
    <?php endif; ?>
            
        <?php } else { ?>
            <div class="alert alert-success text-center"> Aucune réclamation trouvée . <?php } ?> </div>
        
        <!-- Modal pour ajouter une réclamation -->
        <div class="modal fade" id="addReclamationModal" tabindex="-1" aria-labelledby="addReclamationModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addReclamationModalLabel">Ajouter une Réclamation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addReclamationForm" method="POST">
                            <div class="mb-3">
                                <label for="objet" class="form-label">
                                    <i class="fas fa-file-alt"></i> 
                                </label>
                                <input type="text" id="objet" name="objet" class="form-control" placeholder="Décrivez brièvement votre réclamation..." required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="fas fa-file-signature"></i> 
                                </label>
                                <textarea id="description" name="description" class="form-control" rows="3" placeholder="Expliquez en détail votre réclamation..." required></textarea>
                            </div>

                            <!-- Use custom form-row class for Priorité and État -->
                            <div class="form-row mb-3">
                                <div class="form-group">
                                    <label for="priorite" class="form-label">
                                        <i class="fas fa-exclamation-circle"></i> 
                                    </label>
                                    <select id="priorite" name="priorite" class="form-control">
                                        <option value="" disabled selected>Choisir une priorité</option>
                                        <option value="basse">Basse</option>
                                        <option value="moyenne">Moyenne</option>
                                        <option value="haute">Haute</option>
                                    </select>

                                </div>

                                <div class="form-group">
                                    <label for="etat" class="form-label">
                                        <i class="fas fa-tasks"></i> 
                                    </label>
                                    <select id="etat" name="etat" class="form-control">
                                        <option value="En attente">En attente</option>
                                    </select>
                                </div>
                            </div>

                            <hr>

                            <div class="mb-3">
                                <button type="submit" class="btn btn-success">Ajouter</button>
                                <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal">Fermer</button>
                            </div>

                            <div id="formMessage" style="margin-top: 10px; font-weight: bold;"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

<footer class="footer mt-auto py-3 custom-footer">
    <div class="container text-center">
        <span class="text-muted ">&copy; <?php echo date('Y'); ?> Kiwi Softwares. Tous droits réservés.</span>
    </div>
</footer>

<script src="../js/script.js"></script>
<script>

function setupTableSearch() {
    const searchInput = document.getElementById("searchInput");
    const paginationContainer = document.getElementById("paginationContainer");
    const table = document.getElementById("reclamationTable");
    
    if (!searchInput || !table) return;

    searchInput.addEventListener("input", function() {
        const input = this.value.trim().toUpperCase();
        const rows = table.querySelectorAll("tbody tr");
        const criteria = document.querySelector('input[name="searchCriteria"]:checked')?.value || "objet";
        let hasResults = false;

        // Determine column index based on criteria
        let columnIndex;
        if (criteria === "objet") columnIndex = 0;      // First column (Objet)
        else if (criteria === "date") columnIndex = 3;  // Fourth column (Date)
        else if (criteria === "etat") columnIndex = 5; // Sixth column (État)

        rows.forEach(row => {
            const cells = row.querySelectorAll("td");
            if (cells.length > columnIndex) {
                const cellText = cells[columnIndex].textContent.toUpperCase();
                if (input === "" || cellText.includes(input)) {
                    row.style.display = "";
                    hasResults = true;
                } else {
                    row.style.display = "none";
                }
            }
        });

        // Show/hide table header
        const thead = table.querySelector("thead");
        if (thead) thead.style.display = hasResults || input === "" ? "" : "none";

        // Handle no results message
        const resultsContainer = document.querySelector(".results-container");
        if (resultsContainer) {
            const existingMessage = resultsContainer.querySelector(".no-results-message");
            if (existingMessage) existingMessage.remove();

            if (!hasResults && input !== "") {
                const messageDiv = document.createElement("div");
                messageDiv.className = "alert alert-light text-center no-results-message";
                messageDiv.innerHTML = '<i class="fas fa-info-circle"></i> Aucune réclamation trouvée correspondant à votre recherche.';
                resultsContainer.appendChild(messageDiv);
            }
        }

        // Show/hide pagination
        if (paginationContainer) {
            paginationContainer.style.display = input === "" ? "block" : "none";
        }
    });
}

document.addEventListener("DOMContentLoaded", function() {
    setupTableSearch();
    
    // Trigger search if there's already text in the input
    const searchInput = document.getElementById("searchInput");
    if (searchInput && searchInput.value.trim() !== "") {
        searchInput.dispatchEvent(new Event('input'));
    }
});
</script>
</body>
</html>
