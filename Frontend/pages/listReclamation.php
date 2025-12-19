<?php 
include_once('../../Backend/controllers/reclamationController.php');

// Récupérer les paramètres de pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 8; // Number of reclamations per page
$offset = ($page - 1) * $limit;

// Récupérer les réclamations pour la page courante
$controller = new ReclamationController();
$reclamations = $controller->listAll($offset, $limit);
$Totalreclamations = $controller->getTotalReclamations();

// Calculer le nombre total de pages
$totalPages = ceil($Totalreclamations / $limit);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiwi Softwares - Réclamations</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="../css/admin.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="body">

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">
        <img src="../images/LOGO.png" alt="Logo">
    </div>

    <!--  Tableau de bord -->
    <a href="acceuilAdmin.php" id="dashboardLink">
        <i class="fas fa-chart-line"></i> Tableau de bord
    </a>

    <!--  Tables -->
    <a href="javascript:void(0);" id="tablesLink" onclick="toggleTablesMenu()">
        <i class="fas fa-table"></i> Tables <i class="fas fa-chevron-down" style="margin-left: auto;"></i>
    </a>
    <div class="sub-menu-box" id="tablesMenu">
        <a href="listEmployee.php" id="employeesLink" style="display: flex; align-items: center;">
            <i class="fas fa-users"></i>  Table des employés
        </a>
        <a href="listReclamation.php" id="reclamationLink" style="display: flex; align-items: center;">
            <i class="fas fa-exclamation-circle"></i> Table des réclamations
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

    <!-- Déconnexion -->
    <a href="javascript:void(0);" onclick="confirmLogout()">
        <i class="fas fa-sign-out-alt"></i> Déconnexion
    </a>
</div>

<div class="main">
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Liste des Réclamations</h2>
        </div>
        <div class="total-icon">
            <i class="fas fa-clipboard-list"></i>
            <div class="reclamation-count"  title="Total de réclamations"><?php echo $Totalreclamations; ?></div>
        </div>

<div class="d-flex gap-3 mb-4"> 
    <!-- Filtrage des réclamations -->
    <div class="filter-container card p-3 flex-shrink-0" style="width: 220px;"> 
        <form id="filterForm">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="filterEtat" id="filterEnCours" value="En cours" onchange="filterReclamations()">
                <label class="form-check-label" for="filterEnCours"> En cours</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="filterEtat" id="filterCloturee" value="Clôturée" onchange="filterReclamations()">
                <label class="form-check-label" for="filterCloturee"> Clôturée</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="filterEtat" id="filterAttente" value="En attente" onchange="filterReclamations()">
                <label class="form-check-label" for="filterAttente"> En Attente</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="filterEtat" id="filterAnnulee" value="Annulée" onchange="filterReclamations()">
                <label class="form-check-label" for="filterAnnulee"> Annulée</label>
            </div>
        </form>
    </div>

    
    <div class="card flex-grow-1"> 
        <div class="card-body">
            <div class="search-container mb-3">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="searchInput1" class="form-control search-input" placeholder="Rechercher une réclamation ...." oninput="searchReclamations()">
                </div>
            <div class="d-flex justify-content-between align-items-center">
                <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria1" value="objet" onchange="searchReclamations()" checked>
                <label class="form-check-label" for="searchObjet"><i class="fas fa-book"></i> Objet</label>
                </div>
                <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria1" value="auteur" onchange="searchReclamations()" >
                <label class="form-check-label" for="searchAuteur"><i class="fas fa-user"></i> Auteur</label>
                </div>
                <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="searchCriteria1" value="priorite" onchange="searchReclamations()" >
                <label class="form-check-label" for="searchPriorite"><i class="fas fa-exclamation-circle"></i> Priorité</label>
                </div>
            </div>
        </div>
    </div>
</div>
        <?php if (is_array($reclamations) && !empty($reclamations)) { ?>
            <div class="results-container">
                <table id="reclamationTable" class=" table table-striped table-hover ">
                    <thead class="table-dark">
                        <tr>
                            <th>N°</th>
                            <th>Objet</th>
                            <th>Priorité</th>
                            <th>État</th>
                            <th>Date Création</th>
                            <th>Date Modification</th>
                            <th>Auteur</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($reclamations as $reclamation) {
                            $fullName = ($reclamation['auteur_supprime'] == 1) 
                                ? 'Employé supprimé' 
                                : $reclamation['auteur_nom'] . ' ' . $reclamation['auteur_prenom'];
                            
                            $rowClass = ($reclamation['auteur_supprime'] == 1) ? 'table-secondary' : '';
                            
                            $editButtonDisabled = ($reclamation['etat'] == 'Annulée'|| $reclamation['auteur_supprime'] == 1) ? 'disabled' : '';;
                        
                            echo "<tr class='$rowClass'>
                                    <td>{$reclamation['idR']}</td>
                                    <td>{$reclamation['objet']}</td>
                                    <td>{$reclamation['priorite']}</td>
                                    <td>{$reclamation['etat']}</td>
                                    <td>{$reclamation['date']}</td>
                                    <td>{$reclamation['date_modification']}</td>
                                    <td>{$fullName}</td>
                                    <td>";
                            
                            echo "<a class='btn btn-primary btn-sm' href='javascript:void(0);' onclick='viewReclamation({$reclamation['idR']})'>
                                    <i class='fas fa-eye'></i>
                                  </a>";
                            
                            if ($editButtonDisabled) {
                                echo "<a class='btn btn-warning btn-sm disabled' href='#' role='button'>
                                        <i class='fas fa-edit'></i>
                                      </a>";
                            } else {
                                echo "<a class='btn btn-warning btn-sm' href='../../Backend/réclamations/edit.php?idR={$reclamation['idR']}'>
                                        <i class='fas fa-edit'></i>
                                      </a>";
                            }
                            
                            echo "<a class='btn btn-danger btn-sm' href='../../Backend/réclamations/delete.php?idR={$reclamation['idR']}' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cette réclamation ?\");'>
                                    <i class='fas fa-trash-alt'></i>
                                  </a>";
                        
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
        <?php } 
        else { ?>
            <div class="alert alert-success text-center">
            <p>Aucune réclamation disponible.</p></div>
        <?php } ?>
         
        
<!-- Modal pour afficher la description complète -->
<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Détails de la réclamation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="modalDescriptionContent">
                    <!-- La description sera insérée ici -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
        </div>
        <footer class="footer mt-auto  custom-footer">
            <div class="container text-center">
                <span class="text-muted">&copy; <?= date('Y') ?> Kiwi Softwares. Tous droits réservés.</span>
            </div>
        </footer>
        </div>
       
    </div>
    
   
    <script src="../js/script.js" >

</script>


</body>
</html>
