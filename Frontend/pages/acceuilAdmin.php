<?php
include_once('../../Backend/controllers/reclamationController.php');
include_once('../../Backend/database/config.php');
include_once('../../Backend/controllers/employeController.php');
require_once __DIR__.'/../../Backend/controllers/AvisController.php';

$reclamationController = new ReclamationController();
$employeeController = new EmployeController();


$total = $reclamationController->getTotalReclamations();
$closed = $reclamationController->getClosedReclamations();
$ongoing = $reclamationController->getOngoingReclamations();
$monthlyReclamations = $reclamationController->getMonthlyReclamations(); 
$priorityReclamations = $reclamationController->getReclamationsByPriority();
$totalEmployees = $employeeController->getTotalEmployees();
$topEmployees = $employeeController->getTopEmployeesWithReclamations();

$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 1;
$controller = new AvisController();
$avisList = $controller->getPaginatedAvis(($currentPage - 1) * $itemsPerPage, $itemsPerPage);
$totalAvis = $controller->getTotalAvisCount();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiwi Softwares - Tableau de bord</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/flatpickr.min.css">
    <link href="../css/admin.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.9/dist/l10n/fr.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-style"></script>
</head>

<style>
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(117, 16, 16, 0.1);
        transition: transform 0.3s ease-in-out;
        background-color: #a9dfa1;
    }

    .card:hover {
        transform: translateY(-8px);
    }

    .card-title {
        font-size: 1.3rem;
        color: black;
        font-weight: bold;
    }

    .display-4 {
        font-weight: 700;
        color: rgb(121, 31, 31);
    }

    .filter-section {
        background: var(--light-green);
        border-radius: 10px;
        padding: 1.2rem;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        margin-bottom: 3rem;
    }

    .filter-input {
        background-color: rgb(0, 0, 0);
        color: #333333;
        border: 1px solid rgb(1, 20, 5);
        border-radius: 5px;
        padding: 10px;
    }

    .page-title-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    h2 {
        font-family: Arial, Helvetica, sans-serif;
        font-weight: bold;
        font-style: normal;
        text-shadow: 2px 2px 3px #34474b;
        color: #35702c;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 10px;
        margin: 0;
    }

    #date-time {
        font-size: 1.1rem;
        color:color: rgb(121, 31, 31);
        background: rgba(255, 255, 255, 0.8);
        padding: 8px 15px;
        border-radius: 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .list-group-item {
        background-color: #a9dfa1;
        display: flex;
        align-items: center;
        padding-left: 10px;
        border: 1px solid rgb(82, 84, 85);
        color: rgb(82, 84, 85);
        gap: 10px;
    }

    canvas {
        margin-top: 0.5rem;
        border-radius: 8px;
        max-height: 300px;
        width: 100% !important;
    }

    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }

    @media (max-width: 768px) {
        .page-title-container {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        #date-time {
            align-self: flex-end;
        }
    }
</style>

<body class="body">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <img src="../images/LOGO.png" alt="Logo">
        </div>

        <!-- Dashboard Link -->
        <a href="acceuilAdmin.php" id="dashboardLink">
            <i class="fas fa-chart-line"></i> tableau de bord
        </a>
        
        <!-- Tables Section -->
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

        <!-- Manage Employees -->
        <a href="manageEmployee.php" id="manageEmployeeLink">
            <i class="fas fa-users-cog"></i> Gérer les employés
        </a>

        <!-- Profile Link -->
        <a href="adminProfile.php" id="profileLink">
            <i class="fas fa-user"></i> Profile
        </a>
        
        <!-- Logout Link -->
        <a href="javascript:void(0);" onclick="confirmLogout()">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
        </a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="container mt-5">
            <div class="page-title-container">
                <h2>Tableau de bord</h2>
                <div id="date-time" class="date acs"></div>
            </div>

            <!-- Stats Cards Section -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title"> Total des Employés</h5>
                            <p class="card-text display-4" id="total-employees"><?= $totalEmployees ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Réclamations Totales</h5>
                            <p class="card-text display-4" id="total-reclamations"><?= $total ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Réclamations Clôturées</h5>
                            <p class="card-text display-4" id="closed-reclamations"><?= $closed ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Réclamations En Attentes</h5>
                            <p class="card-text display-4" id="ongoing-reclamations"><?= $ongoing ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts and Employee Rankings Section -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card text-center mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Réclamations Mensuelles</h5>
                            <div class="chart-container">
                                <canvas id="monthlyReclamationChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="card text-center mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Top 3 Employés avec le Plus de Réclamations</h5>
                            <ul class="list-group">
                                <?php foreach ($topEmployees as $index => $employee): ?>
                                    <li class="list-group-item">
                                        <?php
                                        if ($index == 0) {
                                            echo '<i class="fas fa-star" style="color: gold;"></i>';
                                        } elseif ($index == 1) {
                                            echo '<i class="fas fa-star" style="color: silver;"></i>';
                                        } elseif ($index == 2) {
                                            echo '<i class="fas fa-star" style="color: #cd7f32;"></i>';
                                        }
                                        ?>
                                        <?= $employee['nom'] ?> <?= $employee['prenom'] ?>  -  <?= $employee['reclamation_count'] ?> réclamation(s)
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                    </div>
                    
                </div>

                <div class="col-md-6">
                    <div class="card text-center">
                        <div class="card-body">
                            <h5 class="card-title">Réclamations par Priorité</h5>
                            <div class="chart-container">
                                <canvas id="priorityReclamationChart"></canvas>
                            </div>
                        </div>
                    </div>
    
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card border-0" style="background-color: #a9dfa1;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center" style="background-color: #a9dfa1;">
                                <h5 class="card-title mb-0 ">
                                    <i class="fas fa-bullhorn me-2"></i> DERNIERS AVIS
                                </h5>
                                <?php if ($currentPage == 1): ?>
                                <span class="badge text-dark pulse-animation" style="background-color:rgb(212, 201, 44);">
                                    <i class="fas fa-exclamation-triangle me-1"></i> NOUVEAU
                                </span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mt-3" style="background-color: #a9dfa1;">
                                <?php foreach ($avisList as $avis): ?>
                                <div class="alert border-0 mb-3" style="background-color: #a9dfa1;">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-info-circle fa-2x me-3 text-dark"></i>
                                        </div>
                                        <div class="flex-grow-1 text-break">    
                                            <p class="mb-1 text-wrap text-dark">
                                                <?= htmlspecialchars($avis['contenu']) ?>
                                            </p>
                                            <hr class="my-2 bg-dark opacity-25">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <p class="mb-0 small" style="color: rgba(0,0,0,0.6);">
                                                    Posté le <?= htmlspecialchars($avis['date_avis']) ?> par <?= htmlspecialchars($avis['prenom'].' '.$avis['nom']) ?>
                                                </p>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <?php if ($currentPage > 1): ?>
                                                    <a href="?page=<?= $currentPage - 1 ?>" class="btn btn-primary" title="Voir les plus récents">
                                                        <i class="fas fa-arrow-up"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if (($currentPage * $itemsPerPage) < $totalAvis): ?>
                                                    <a href="?page=<?= $currentPage + 1 ?>" class="btn btn-success ms-1" title="Voir les anciens avis">
                                                        <i class="fas fa-history"></i>
                                                    </a>
                                                    <?php else: ?>
                                                    <button class="btn btn-outline-secondary ms-1" disabled title="Plus d'avis disponibles">
                                                        <i class="fas fa-history"></i>
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
              
            <footer class="footer mt-auto custom-footer">
                <div class="container text-center">
                    <span class="text-muted">&copy; <?= date('Y') ?> Kiwi Softwares. Tous droits réservés.</span>
                </div>
            </footer>
        </div>
    </div>
     <script src="../js/script.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // Priority Chart (3D Pie)
        const priorityData = <?php echo json_encode($priorityReclamations); ?>;
        const priorityLabels = Object.keys(priorityData);
        const priorityCounts = Object.values(priorityData);

        const ctxPriority = document.getElementById('priorityReclamationChart');
        if (ctxPriority) {
            new Chart(ctxPriority, {
                type: 'doughnut',
                data: {
                    labels: priorityLabels,
                    datasets: [{
                        label: 'Réclamations par Priorité',
                        data: priorityCounts,
                        backgroundColor: [
                            'rgba(167, 13, 28, 0.8)',
                            'rgba(255, 193, 7, 0.8)',
                            'rgba(13, 110, 253, 0.8)'
                        ],
                        borderColor: [
                            'rgba(220, 53, 69, 1)',
                            'rgba(255, 193, 7, 1)',
                            'rgba(13, 110, 253, 1)'
                        ],
                        borderWidth: 1,
                        hoverOffset: 20,
                        weight: 0.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                },
                                padding: 20
                            }
                        },
                        tooltip: {
                            enabled: true,
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        },
                        datalabels: {
                            display: false
                        }
                    },
                    cutout: '0%',
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            });
        }

        // Monthly Chart (3D Bar)
        const monthlyData = <?php echo json_encode($monthlyReclamations); ?>;
        const months = monthlyData.map(item => item.month);
        const values = monthlyData.map(item => item.total);

        const ctxMonthly = document.getElementById('monthlyReclamationChart');
        if (ctxMonthly) {
            new Chart(ctxMonthly, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Réclamations Mensuelles',
                        data: values,
                        backgroundColor: 'rgba(76, 175, 80, 0.7)',
                        borderColor: 'rgba(76, 175, 80, 1)',
                        borderWidth: 2,
                        borderRadius: 6,
                        hoverBackgroundColor: 'rgba(76, 175, 80, 0.9)',
                        hoverBorderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeOutQuart'
                    }
                }
            });
        }

        // Sidebar functions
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
    });

    // Date and time formatting
    function formatDateTime() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };
        return now.toLocaleString('fr-FR', options);
    }

    function updateDateTime() {
        document.getElementById('date-time').innerHTML = formatDateTime();
    }

    updateDateTime();
    setInterval(updateDateTime, 1000);
    </script>
</body>
</html>