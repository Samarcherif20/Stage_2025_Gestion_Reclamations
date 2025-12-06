<?php
include_once('../../Backend/controllers/employeController.php');

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 9; // Number of employees per page
$offset = ($page - 1) * $limit;

// Get employee list and total employee count
$controller = new EmployeController();
$employees = $controller->listEmployees($offset, $limit);
$totalEmployees = $controller->getTotalEmployees();
$totalPages = ceil($totalEmployees / $limit);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiwi Softwares - Gestion des employés</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> 
    <link href="../css/admin.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="body">
<div class="sidebar">
    <div class="logo">
        <img src="../images/LOGO.png" alt="Logo">
    </div> 

    <!-- tableau de bord -->
    <a href="acceuilAdmin.php" id="dashboardLink">
        <i class="fas fa-chart-line"></i> Tableau de bord
    </a>
    
    <!-- Tables-->
    <a href="javascript:void(0);" id="tablesLink" onclick="toggleTablesMenu()">
        <i class="fas fa-table"></i> Tables <i class="fas fa-chevron-down" style="margin-left: auto;"></i>
    </a>

    <div class="sub-menu-box" id="tablesMenu">
        <a href="listEmployee.php" id="employeesLink" style="display: flex; align-items: center;">
            <i class="fas fa-users"></i> Table employés
        </a>
        <a href="listReclamation.php" id="reclamationLink" style="display: flex; align-items: center;">
            <i class="fas fa-exclamation-circle"></i>  Table Réclamations
        </a>
    </div>

    <!-- Gérer les employés -->
    <a href="manageEmployee.php" id="manageEmployeeLink">
        <i class="fas fa-users-cog"></i> Gérer les employés
    </a>
    
    <!-- Profil  -->
    <a href="adminProfile.php" id="profileLink">
        <i class="fas fa-user"></i> Profil
    </a>
    
    <!--Déconnexion -->
    <a href="javascript:void(0);" onclick="confirmLogout()">
        <i class="fas fa-sign-out-alt"></i> Déconnexion
    </a>
</div>
<div class="main">
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Gestion des employés</h2>
            <a class="btn btn-outline-dark" href="../../Backend/employés/add.php" role="button"><i class="bi bi-person-fill-add"></i></a>
        </div>
      
        <!-- Conteneur de recherche -->
        <div class="search-container mb-4 p-3 border rounded">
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
                <label class="form-check-label" for="searchEmail"><i class="fas fa-envelope"></i> Adresse</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria" id="searchFonction" value="fonction">
                <label class="form-check-label" for="searchFonction"><i class="fas fa-briefcase"></i> Fonction</label>
            </div>
        </div>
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
                <?php
                foreach ($employees as $employe) {
                    echo "<tr>
                            <td>{$employe['idE']}</td>
                            <td>{$employe['nom']}</td>
                            <td>{$employe['prenom']}</td>
                            <td>{$employe['telephone']}</td>
                            <td>{$employe['email']}</td>
                            <td>{$employe['date_affectation']}</td>
                            <td>{$employe['fonction']}</td>
                            <td>
                                <a class='btn btn-warning btn-sm' href='../../Backend/employés/edit.php?idE={$employe['idE']}'>
                                    <i class='bi bi-person-fill-gear'></i>
                                </a>
                                <a class='btn btn-danger btn-sm' href='../../Backend/employés/delete.php?idE={$employe['idE']}' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cet employé ?\");'>
                                   <i class='bi bi-person-fill-x'></i>
                                </a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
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

        <footer class="text-center">
            <p>&copy; 2025 Gestion des employés - Kiwi Software</p>
        </footer>
    </div>
</div>

<!-- Recherche -->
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
</script>
<script>
    function confirmLogout() {
        if (confirm("Are you sure you want to log out?")) {
            window.location.href = "../../index.php";
        }
    }
</script>

<!-- Sidebar Menu Toggle  -->
<script>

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
        link.addEventListener('click', function() {
            setLinkActive(link.id);
        });
    });

    window.onload = setActiveLink;
</script>

</body>
</html>
