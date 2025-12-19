<?php
include_once('../../Backend/controllers/employeController.php');

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
<<<<<<< HEAD
$limit = 6; // Number of employees per page
=======
$limit = 11; // Number of employees per page
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
$offset = ($page - 1) * $limit;

// Get employee list and total employee count
$controller = new EmployeController();
$employees = $controller->listEmployees($offset, $limit);
$totalEmployees = $controller->getTotalEmployees();
$totalPages = ceil($totalEmployees / $limit);
<<<<<<< HEAD


=======
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiwi Softwares - Employés</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
    <link href="../css/admin.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="body">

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

    <!--  Gérer les employés -->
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

<div class="main">
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Liste des employés</h2>
        </div>
        <div class="total-icon">
            <i class="fas fa-users"></i>
            <div class="reclamation-count"  title="Total d'Employés"><?php echo $totalEmployees; ?></div>
        </div>

        <!-- Conteneur de recherche -->
<<<<<<< HEAD
        <div class="search-container mb-4 p-3 ">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="searchInput" class="form-control search-input" placeholder="Rechercher un employé..."oninput="searchEmployees()">
=======
        <div class="search-container mb-4 p-3 border rounded">
            <i class="fas fa-search search-icon"></i>
            <input type="text" id="searchInput" class="form-control search-input" placeholder="Rechercher un employé...">
>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchName" value="name" checked>
                <label class="form-check-label" for="searchName"><i class="fas fa-user"></i> Nom</label>
            </div>
<<<<<<< HEAD
            
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchEmail" value="email">
                <label class="form-check-label" for="searchEmail"><i class="fas fa-envelope"></i> Adresse </label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchFonction" value="fonction">
                <label class="form-check-label" for="searchFonction"><i class="fas fa-briefcase"></i> Poste</label>
            </div>
        </div>
        <?php if (is_array($employees) && !empty($employees)): ?>
    <div class="results-container">
        <!-- Employees Grid -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-4">
            <?php foreach ($employees as $employe): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <?= htmlspecialchars($employe['nom']) ?> 
                                <?= htmlspecialchars($employe['prenom']) ?>
                            </h5>
                            <span class="badge bg-dark rounded-pill">#<?= htmlspecialchars($employe['idE']) ?></span>
                        </div>
                        <div class="card-body bg-white ">
                            <ul class="list-unstyled mb-0">
                            <div class="row g-2 mb-2 pb-2 border-bottom">
    <div class="col-5 fw-bold">Téléphone :</div>
    <div class="col-7 text-muted"><?= htmlspecialchars($employe['telephone']) ?></div>
</div>
<div class="row g-2 mb-2 pb-2 border-bottom">
    <div class="col-5 fw-bold">Adresse Email :</div>
    <div class="col-7 ">
        <a href="https://mail.google.com/mail/?view=cm&to=<?= urlencode($employe['email']) ?>" 
           target="_blank" 
           class="text-success">
            <?= htmlspecialchars($employe['email']) ?>
        </a>
    </div>
</div>
<div class="row g-2 mb-2 pb-2 border-bottom">
    <div class="col-5 fw-bold">Date d'affectation :</div>
    <div class="col-7 text-muted"><?= date('d/m/Y', strtotime($employe['date_affectation'])) ?></div>
</div>
<div class="row g-2 mb-0">
    <div class="col-5 fw-bold">Poste de travail :</div>
    <div class="col-7 text-muted"><?= htmlspecialchars($employe['fonction']) ?></div>
</div>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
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

<?php else: ?>
    <div class="alert alert-info text-center my-5">
        <i class="fas fa-info-circle me-2"></i>Aucun employé disponible.
    </div>
<?php endif; ?>

    </div>
    <footer class="footer mt-auto  custom-footer">
            <div class="container text-center">
                <span class="text-muted">&copy; <?= date('Y') ?> Kiwi Softwares. Tous droits réservés.</span>
            </div>
        </footer>
</div>
<script src="../js/script.js" >
</script>
=======
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchPrenom" value="prenom">
                <label class="form-check-label" for="searchPrenom"><i class="fas fa-user"></i> Prénom</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchEmail" value="email">
                <label class="form-check-label" for="searchEmail"><i class="fas fa-envelope"></i> Adresse</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchFonction" value="fonction">
                <label class="form-check-label" for="searchFonction"><i class="fas fa-briefcase"></i> Fonction</label>
            </div>
        </div>
        <?php if (is_array($employees) && !empty($employees)) { ?>
        <div class="results-container">
        <table class="table table-striped table-hover" id="employeeTable">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Date d'affectation</th>
                    <th>Fonction</th>
                  
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($employees as $employe) {
                    echo "<tr>
                            <td>{$employe['nom']}</td>
                            <td>{$employe['prenom']}</td>
                            <td>{$employe['telephone']}</td>
                            <td>{$employe['email']}</td>
                            <td>{$employe['date_affectation']}</td>
                            <td>{$employe['fonction']}</td>
                           
                        </tr>";
                }
                ?>
            </tbody>
        </table>
        </div>
        <?php if ($totalPages > 1): ?>
                <div id="paginationContainer" class="container my-5">                    <!-- Pagination controls -->
                    <nav aria-label="Page navigation example">
                        <ul class="pagination">
                            <?php if ($page > 1): ?>
                                <li class="page-item"><a class="page-link" href="?page=<?php echo $page - 1; ?>">Précédent</a></li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <li class="page-item"><a class="page-link" href="?page=<?php echo $page + 1; ?>">Suivant</a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        <?php } else { ?>
            <p>Aucun employé disponible.</p>
        <?php } 
        ?>
        <footer class="text-center">
            <p>&copy; 2025 Liste des employés - Kiwi Softwares</p>
        </footer>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById('searchInput');
    const table = document.getElementById('employeeTable');
    const paginationContainer = document.getElementById('paginationContainer');

    input.addEventListener('keyup', function () {
        const filter = input.value.toUpperCase();
        const tr = table.getElementsByTagName('tr');
        const searchCriteria = document.querySelector('input[name="searchCriteria"]:checked').value;

        for (let i = 1; i < tr.length; i++) {
            tr[i].style.display = 'none';
            const td = tr[i].getElementsByTagName('td');
            let txtValue = '';

            if (searchCriteria === 'name') {
                txtValue = td[0]?.textContent || td[0]?.innerText; // Nom
            } else if (searchCriteria === 'prenom') {
                txtValue = td[1]?.textContent || td[1]?.innerText; // Prénom
            } else if (searchCriteria === 'email') {
                txtValue = td[3]?.textContent || td[3]?.innerText; // Email
            } else if (searchCriteria === 'fonction') {
                txtValue = td[5]?.textContent || td[5]?.innerText; // Fonction
            }

            if (txtValue.toUpperCase().indexOf(filter) > -1) {
                tr[i].style.display = '';
            }
        }

        // Toggle visibility of pagination container
        if (input.value.length > 0) {
            paginationContainer.style.display = 'none';
        } else {
            paginationContainer.style.display = 'block';
        }
    });
});

function confirmLogout() {
    if (confirm("Are you sure you want to log out?")) {
        window.location.href = "../../index.php";
    }
}

function toggleTablesMenu() {
    document.getElementById('tablesMenu').classList.toggle('visible');
}

function setActiveLink() {
    const activeLink = localStorage.getItem('activeLink') || 'dashboardLink';
    document.getElementById(activeLink).classList.add('active');
}

function setLinkActive(linkId) {
    localStorage.setItem('activeLink', linkId);
    document.querySelectorAll('.sidebar a').forEach(link => link.classList.remove('active'));
    document.getElementById(linkId).classList.add('active');
}

document.querySelectorAll('.sidebar a').forEach(link => {
    link.addEventListener('click', function () {
        setLinkActive(link.id);
    });
});

document.getElementById('searchInput').addEventListener('input', handleSearchInput);

window.onload = setActiveLink;

</script>

>>>>>>> db9ce2f0306f5c303fe2782539890b20c5f10014
</body>
</html>
