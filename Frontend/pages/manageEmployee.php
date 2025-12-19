<?php
include_once('../../Backend/controllers/employeController.php');

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 6; // Nombre d'employés par page
$offset = ($page - 1) * $limit;

// Récupération de la liste des employés et du total
$controller = new EmployeController();
$employees = $controller->listEmployees($offset, $limit);
$totalEmployees = $controller->getTotalEmployees();
$totalPages = ceil($totalEmployees / $limit);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiwi Softwares - Gestion des employés</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> 
    <link href="../css/admin.css" rel="stylesheet">
</head>

<body class="body">

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">
        <img src="../images/LOGO.png" alt="Logo">
    </div>

    <!-- Tableau de bord -->
    <a href="acceuilAdmin.php" id="dashboardLink">
        <i class="fas fa-chart-line"></i> Tableau de bord
    </a>
    
    <!-- Tables -->
    <a href="javascript:void(0);" id="tablesLink" onclick="toggleTablesMenu()">
        <i class="fas fa-table"></i> Tables <i class="fas fa-chevron-down" style="margin-left: auto;"></i>
    </a>
    <div class="sub-menu-box" id="tablesMenu">
        <a href="listEmployee.php" id="employeesLink" style="display: flex; align-items: center;">
            <i class="fas fa-users"></i> Table des employés
        </a>
        <a href="listReclamation.php" id="reclamationLink" style="display: flex; align-items: center;">
            <i class="fas fa-exclamation-circle"></i> Table des réclamations
        </a>
    </div>

    <!-- Gérer les employés -->
    <a href="manageEmployee.php" id="manageEmployeeLink">
        <i class="fas fa-users-cog"></i> Gérer les employés
    </a>

    <!-- Profil -->
    <a href="adminProfile.php" id="profileLink">
        <i class="fas fa-user"></i> Profil
    </a>
    
    <!-- Déconnexion -->
    <a href="javascript:void(0);" onclick="confirmLogout()">
        <i class="fas fa-sign-out-alt"></i> Déconnexion
    </a>
</div>

<!-- Historique des suppressions -->
<div class="history-sidebar" id="historySidebar">
    <div class="history-header">
        <h5>Historique des suppressions</h5>
        <button class="close-history" onclick="closeHistorySidebar()">&times;</button>
    </div>
    <div class="history-content" id="historyContent">
        <!-- Le contenu de l'historique sera chargé ici -->
    </div>
</div>

<div class="main">
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Gestion des employés</h2>
            <div class="total-icon" onclick="openHistorySidebar()">
                <i class="bi bi-archive"></i>
                <div class="reclamation-count" title="Historique des suppressions"></div>
            </div>
           
            <a class="btn btn-dark" href="../../Backend/employés/add.php" role="button">
                <i class="bi bi-person-fill-add"></i> Ajouter un employé
            </a>
        </div>
         
        <!-- Conteneur de recherche -->
        <div class="search-container mb-4 p-3">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="searchInput" class="form-control search-input" placeholder="Rechercher un employé...">
            
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchName" value="name" checked>
                <label class="form-check-label" for="searchName"><i class="fas fa-user"></i> Nom</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchPrenom" value="prenom">
                <label class="form-check-label" for="searchPrenom"><i class="fas fa-user"></i> Prénom</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchEmail" value="email">
                <label class="form-check-label" for="searchEmail"><i class="fas fa-envelope"></i> Email</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchFonction" value="fonction">
                <label class="form-check-label" for="searchFonction"><i class="fas fa-briefcase"></i> Poste</label>
            </div>
        </div>

        <!-- Conteneur des résultats -->
        <div class="results-container">
            <?php if (is_array($employees) && !empty($employees)) { ?>
                <table class="table table-striped table-hover" id="employeeTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Téléphone</th>
                            <th>Email</th>
                            <th>Date d'affectation</th>
                            <th>Fonction</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $employe): ?>
                            <tr>
                                <td><?= htmlspecialchars($employe['idE']) ?></td>
                                <td><?= htmlspecialchars($employe['nom']) ?></td>
                                <td><?= htmlspecialchars($employe['prenom']) ?></td>
                                <td><?= htmlspecialchars($employe['telephone']) ?></td>
                                <td><?= htmlspecialchars($employe['email']) ?></td>
                                <td><?= htmlspecialchars($employe['date_affectation']) ?></td>
                                <td><?= htmlspecialchars($employe['fonction']) ?></td>
                                <td>
                                    <a class="btn btn-warning btn-sm" href="../../Backend/employés/edit.php?idE=<?= $employe['idE'] ?>">
                                        <i class="bi bi-person-fill-gear"></i>
                                    </a>
                                    <a class="btn btn-danger btn-sm" href="../../Backend/employés/delete.php?idE=<?= $employe['idE'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet employé ?');">
                                        <i class="bi bi-person-fill-x"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div id="paginationContainer" class="container">
                        <nav aria-label="Navigation des employés">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?= $page - 1 ?>" aria-label="Précédent">
                                            <span aria-hidden="true">&laquo;</span>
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
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                <?php endif; ?>
            <?php } else { ?>
                <div class="alert alert-info text-center">
                    <p><i class="fas fa-info-circle"></i> Aucun employé disponible.</p>
                </div>
            <?php } ?>
        </div>
    </div>
   
    <footer class="footer mt-auto custom-footer">
        <div class="container text-center">
            <span class="text-muted">&copy; <?= date('Y') ?> Kiwi Softwares. Tous droits réservés.</span>
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/script.js"></script>
<script>
// Employee Table Search Functionality
function setupEmployeeSearch() {
    const searchInput = document.getElementById("searchInput");
    const paginationContainer = document.getElementById("paginationContainer");
    const tableHead = document.querySelector("#employeeTable thead");
    const resultsContainer = document.querySelector(".results-container");
    
    if (searchInput) {
        searchInput.addEventListener("input", function() {
            const input = searchInput.value.toUpperCase();
            const rows = document.querySelectorAll("#employeeTable tbody tr");
            const criteria = document.querySelector('input[name="searchCriteria"]:checked')?.value;
            let hasResults = false;

            rows.forEach(row => {
                let cellText = '';
                const cells = row.querySelectorAll("td");
                
                // Determine which cell to search based on criteria
                if (criteria === "name") {
                    cellText = cells[1]?.textContent.toUpperCase(); // Nom
                } else if (criteria === "prenom") {
                    cellText = cells[2]?.textContent.toUpperCase(); // Prénom
                } else if (criteria === "email") {
                    cellText = cells[4]?.textContent.toUpperCase(); // Email
                } else if (criteria === "fonction") {
                    cellText = cells[6]?.textContent.toUpperCase(); // Fonction
                }
                
                if (cellText && cellText.includes(input)) {
                    row.style.display = "";
                    hasResults = true;
                } else {
                    row.style.display = "none";
                }
            });

            // Handle table header visibility
            if (tableHead) {
                tableHead.style.display = hasResults ? "" : "none";
            }

            // Handle no results message
            const existingMessage = document.querySelector(".no-results-message");
            if (existingMessage) {
                existingMessage.remove();
            }

            if (!hasResults && resultsContainer) {
                const messageDiv = document.createElement("div");
                messageDiv.className = "alert alert-info text-center no-results-message";
                messageDiv.innerHTML = '<i class="fas fa-info-circle"></i> Aucun employé trouvé correspondant à votre recherche.';
                resultsContainer.appendChild(messageDiv);
            }

            // Handle pagination visibility
            if (paginationContainer) {
                paginationContainer.style.display = input.length > 0 ? "none" : "block";
            }
        });
    }
}

// Initialize the search functionality when the page loads
document.addEventListener("DOMContentLoaded", function() {
    setupEmployeeSearch();
});
</script>
</body>
</html>