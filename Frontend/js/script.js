
document.addEventListener("DOMContentLoaded", function() {

    setupTrackingToggle();
    setupTableSearch();
    setupDescriptionOverflow();
    setupReclamationForm();
    setupSidebarLinks();
    setupChatFunctions();
    setupPasswordToggle();
    setupEmployeeSearch();
    filterReclamations();
    handleSearch();
    searchEmployees() ;
    loadDeletionHistory();
    openHistorySidebar();
    searchReclamations()
});

// Fonction de recherche pour les employés
function searchEmployees() {
    const searchInput = document.getElementById("searchInput");
    const paginationContainer = document.getElementById("paginationContainer");
    const table = document.getElementById("employeeTable");
    if (!table) return;
    const header = table.querySelector("thead");

    if (searchInput) {
        const input = searchInput.value.trim().toLowerCase();
        const rows = document.querySelectorAll("#employeeTable tbody tr");
        const criteria = document.querySelector('input[name="searchCriteria"]:checked')?.value;
        let hasResults = false;

        rows.forEach(row => {
            let cellText = '';
            if (criteria === "name") {
                cellText = row.querySelector("td:nth-child(2)")?.innerText.toLowerCase();
            } else if (criteria === "prenom") {
                cellText = row.querySelector("td:nth-child(3)")?.innerText.toLowerCase();
            } else if (criteria === "email") {
                cellText = row.querySelector("td:nth-child(5)")?.innerText.toLowerCase();
            } else if (criteria === "fonction") {
                cellText = row.querySelector("td:nth-child(7)")?.innerText.toLowerCase();
            }

            if (cellText && cellText.includes(input)) {
                row.style.display = "";
                hasResults = true;
            } else {
                row.style.display = "none";
            }
        });

        // Show/hide header
        if (header) {
            header.style.display = hasResults ? "" : "none";
        }


        // Handle pagination
        if (paginationContainer) {
            paginationContainer.style.display = input.length > 0 ? "none" : "block";
        }
    }
}

// Event listeners
document.getElementById('searchInput').addEventListener('input', searchEmployees);
document.querySelectorAll('input[name="searchCriteria"]').forEach(radio => {
    radio.addEventListener('change', searchEmployees);
});

// Initialize on page load if input already has value
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('searchInput').value) {
        searchEmployees();
    }
});

// 1. Tracking Form Toggle
function setupTrackingToggle() {
    const trackToggle = document.getElementById("trackToggle");
    const trackingForm = document.getElementById("trackingForm");
    if (trackToggle && trackingForm) {
        trackToggle.addEventListener("click", function(e) {
            e.preventDefault();
            trackingForm.classList.toggle("active");
        });
    }
}

// 2. Table Search Functionality
function setupTableSearch() {
    const searchInput = document.getElementById("searchInput");
    const paginationContainer = document.getElementById("paginationContainer");
    const tableHead = document.querySelector("#reclamationTable thead");
    const resultsContainer = document.querySelector(".results-container");
    
    if (searchInput) {
        searchInput.addEventListener("input", function() {
            const input = searchInput.value.toUpperCase();
            const rows = document.querySelectorAll("#reclamationTable tbody tr");
            const criteria = document.querySelector('input[name="searchCriteria"]:checked')?.value;
            let hasResults = false;

            rows.forEach(row => {
                let cellText = '';
                if (criteria === "objet") {
                    cellText = row.querySelector("td:nth-child(1)")?.innerText.toUpperCase();
                } else if (criteria === "date") {
                    cellText = row.querySelector("td:nth-child(4)")?.innerText.toUpperCase();
                } else if (criteria === "etat") {
                    cellText = row.querySelector("td:nth-child(6)")?.innerText.toUpperCase();
                }
                
                if (cellText && cellText.includes(input)) {
                    row.style.display = "";
                    hasResults = true;
                } else {
                    row.style.display = "none";
                }
            });

            // Handle table header and no results message
            if (tableHead) {
                tableHead.style.display = hasResults ? "" : "none";
            }

            // Remove any existing no results message
            const existingMessage = document.querySelector(".no-results-message");
            if (existingMessage) {
                existingMessage.remove();
            }

            // Add no results message if needed
            if (!hasResults && resultsContainer) {
                const messageDiv = document.createElement("div");
                messageDiv.className = "alert alert-light text-center no-results-message";
                messageDiv.innerHTML = '<i class="fas fa-info-circle"></i> Aucune réclamation trouvée correspondant à votre recherche.';
                resultsContainer.appendChild(messageDiv);
            }

            // Handle pagination visibility
            if (paginationContainer) {
                paginationContainer.style.display = input.length > 0 ? "none" : "block";
            }
        });
    }
}
    

// 3. Description Overflow Check
function setupDescriptionOverflow() {
    function checkOverflow() {
        document.querySelectorAll(".description-container").forEach(container => {
            const button = container.nextElementSibling;
            container.style.maxHeight = "none";
            if (container.scrollHeight > 20) {
                button.style.display = "inline";
                container.style.maxHeight = "1.1em";
            } else {
                button.style.display = "none";
                container.style.maxHeight = "none";
            }
        });
    }
    
    window.addEventListener("load", checkOverflow);
    window.addEventListener("resize", checkOverflow);
}

// 4. Reclamation Form Submission
function setupReclamationForm() {
    const reclamationForm = document.getElementById("addReclamationForm");
    if (reclamationForm) {
        reclamationForm.addEventListener("submit", function(e) {
            e.preventDefault();// Empêche le rechargement de la page
            const formData = new FormData(reclamationForm);// Récupère les données du formulaire

            fetch("../../Backend/réclamations/add.php", {//envoie une requete http au back
                method: "POST",
                body: formData
            })
            .then(response => response.json()) // Convertit la réponse en JSON
            .then(data => {
                const messageContainer = document.getElementById("formMessage");
                if (data.success) {
                    messageContainer.style.color = "green";  
                    messageContainer.textContent = "Réclamation ajoutée avec succès!";
                    reclamationForm.reset();
                    setTimeout(() => location.reload(), 1500);  // Recharge la page après 1,5s
                } else {
                    messageContainer.style.color = "red";  
                    messageContainer.textContent = "Erreur lors de l'ajout de la réclamation.";
                }
            })//requete echoue
            .catch(error => {
                console.error("Fetch Error:", error);
                const messageContainer = document.getElementById("formMessage");
                messageContainer.style.color = "red";
                messageContainer.textContent = "Une erreur est survenue.";
            });
        });
    }
}

// 5. Sidebar Links Activation
function setupSidebarLinks() {
    const sidebarLinks = document.querySelectorAll(".sidebar a");
    const currentPath = window.location.pathname.split("/").pop();

    sidebarLinks.forEach(link => {
        const linkPath = link.getAttribute("href").split("/").pop();
        if (linkPath === currentPath) {
            link.classList.add("active");
        } else {
            link.classList.remove("active");
        }
    });

    const activeLinkId = localStorage.getItem("activeLink");
    if (activeLinkId) {
        document.getElementById(activeLinkId)?.classList.add("active");
    }

    sidebarLinks.forEach(link => {
        link.addEventListener("click", function() {
            localStorage.setItem("activeLink", link.id);
        });
    });
}

// 6. Chat Functions
function setupChatFunctions() {
    const chatBtn = document.getElementById("chatBtn");
    const chatBox = document.getElementById("chatBox");
    const closeChat = document.getElementById("closeChat");
    const chatMessages = document.getElementById("chatMessages");
    const chatInput = document.getElementById("chatInput");
    const sendChat = document.getElementById("sendChat");

    if (chatBtn && chatBox && closeChat) {
        chatBtn.addEventListener("click", function() {
            chatBox.classList.toggle("show");
            if (!chatMessages.hasChildNodes()) {
                fetchMessages();
            }
        });

        closeChat.addEventListener("click", function() {
            chatBox.style.display = "none";
        });
    }

    function fetchMessages() {
        fetch("controllers/AvisController.php?action=getAvis")
            .then(response => response.json())
            .then(data => {
                if (data.length > 0) {
                    data.forEach(message => {
                        const newMsg = document.createElement("div");
                        newMsg.textContent = `${message.nom} ${message.prenom}: ${message.avis}`;
                        chatMessages.appendChild(newMsg);
                    });
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                } else {
                    const noMessages = document.createElement("div");
                    noMessages.textContent = "Aucun avis disponible.";
                    chatMessages.appendChild(noMessages);
                }
            })
            .catch(error => console.error("Error fetching messages:", error));
    }

    if (sendChat && chatInput) {
        sendChat.addEventListener("click", function() {
            const message = chatInput.value.trim();
            if (message !== "") {
                const formData = new FormData();
                formData.append("avis", message);

                fetch("../../Backend/controllers/AvisController.php?action=submitAvis", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    chatInput.value = "";
                    const newMsg = document.createElement("div");

                    if (data.status === "success") {
                        newMsg.textContent = "Message envoyé avec succès!";
                        newMsg.style.color = "green";
                    } else {
                        newMsg.textContent = `Erreur: ${data.message}`;
                        newMsg.style.color = "red";
                    }

                    chatMessages.appendChild(newMsg);
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                })
                .catch(error => {
                    console.error("Chat Send Error:", error);
                    const newMsg = document.createElement("div");
                    newMsg.textContent = "Erreur de communication avec le serveur.";
                    newMsg.style.color = "red";
                    chatMessages.appendChild(newMsg);
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                });
            }
        });
    }
}

// 7. Password Visibility Toggle
function setupPasswordToggle() {
    const passwordInput = document.getElementById("new_password");
    const toggleIcon = document.getElementById("togglePassword");
    if (passwordInput && toggleIcon) {
        toggleIcon.addEventListener("click", function() {
            const isPassword = passwordInput.type === "password";
            passwordInput.type = isPassword ? "text" : "password";
            toggleIcon.classList.toggle("bi-eye");
            toggleIcon.classList.toggle("bi-eye-slash");
        });
    }
}

// 8. Employee Search
function setupEmployeeSearch() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.trim().toUpperCase();
        const searchBy = document.querySelector('input[name="searchCriteria"]:checked').value;
        const paginationContainer = document.getElementById('paginationContainer');
        const resultsContainer = document.querySelector('.results-container');
        let hasResults = false;

        // Supprimer le message précédent s'il existe
        const existingMessage = resultsContainer.querySelector('.no-results-message');
        if (existingMessage) {
            existingMessage.remove();
        }

        // Recherche dans les cartes
        document.querySelectorAll('.results-container .col').forEach(card => {
            let content = '';
            
            if (searchBy === 'name') {
                content = card.querySelector('.card-title').textContent;
            } 
            else if (searchBy === 'email') {
                content = card.querySelector('.card-body a[href^="https://mail.google.com"]').textContent;
            }
            else if (searchBy === 'fonction') {
                const rows = card.querySelectorAll('.card-body .row');
                for (const row of rows) {
                    if (row.textContent.includes('Poste de travail :')) {
                        content = row.querySelector('.text-muted').textContent;
                        break;
                    }
                }
            }
            
            const isVisible = content.toUpperCase().includes(searchTerm);
            card.style.display = isVisible ? '' : 'none';
            
            if (isVisible) hasResults = true;
        });

        // Afficher le message si aucun résultat
        if (!hasResults && searchTerm.length > 0) {
            const messageDiv = document.createElement('div');
            messageDiv.className = 'alert alert-light text-center no-results-message mt-3';
            messageDiv.innerHTML = '<i class="fas fa-info-circle"></i> Aucun employé trouvé correspondant à votre recherche.';
            resultsContainer.appendChild(messageDiv);
        }

        // Gérer la pagination
        if (paginationContainer) {
            paginationContainer.style.display = searchTerm.length > 0 ? 'none' : 'block';
        }
    });
}


// Helper Functions
function confirmLogout() {
    if (confirm("Êtes-vous sûr de vouloir vous déconnecter ?")) {
        window.location.href = "../../Backend/logout.php";
    }
}

function toggleDescription(element) {
    const descriptionContainer = element.previousElementSibling;
    if (!descriptionContainer) return;

    if (descriptionContainer.classList.contains("expanded")) {
        descriptionContainer.classList.remove("expanded");
        descriptionContainer.style.maxHeight = "1.1em";
        element.innerText = "Lire plus";
    } else {
        descriptionContainer.classList.add("expanded");
        descriptionContainer.style.maxHeight = "none";
        element.innerText = "Lire moins";
    }
}

function toggleTablesMenu() {
    const tablesMenu = document.getElementById('tablesMenu');
    if (tablesMenu) {
        tablesMenu.classList.toggle('visible');
    }
}

function viewReclamation(idR) {
    fetch('../pages/description.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'idR=' + encodeURIComponent(idR)
    })
    .then(response => response.text())
    .then(data => {
        const modalContent = document.getElementById('modalDescriptionContent');
        if (modalContent) {
            modalContent.innerHTML = data;
            const myModal = new bootstrap.Modal(document.getElementById('descriptionModal'));
            myModal.show();
        }
    })
    .catch(error => {
        console.error('Erreur lors du chargement de la description:', error);
        const modalContent = document.getElementById('modalDescriptionContent');
        if (modalContent) {
            modalContent.innerHTML = 'Erreur lors du chargement de la description.';
            const myModal = new bootstrap.Modal(document.getElementById('descriptionModal'));
            myModal.show();
        }
    });
}
/*
function toggleHistory() {
    const historyPanel = document.getElementById('deletionHistory');
    historyPanel.classList.toggle('open');
    
    // Load history when panel is opened
    if (historyPanel.classList.contains('open') && document.getElementById('historyContent').children.length === 0) {
        loadDeletionHistory();
    }
}

function loadDeletionHistory() {
    fetch('../../Backend/logs/employee_deletions.log')
        .then(response => {
            if (!response.ok) throw new Error('Log file not found');
            return response.text();
        })
        .then(text => {
            const entries = text.trim().split('\n').filter(line => line.trim() !== '');
            const historyContent = document.getElementById('historyContent');
            
            if (entries.length === 0) {
                historyContent.innerHTML = '<p>Aucune suppression enregistrée</p>';
                return;
            }
            
            historyContent.innerHTML = '';
            
            // Process entries in reverse order (newest first)
            entries.reverse().forEach(entry => {
                try {
                    const data = JSON.parse(entry);
                    const historyItem = document.createElement('div');
                    historyItem.className = 'history-item';
                    
                    historyItem.innerHTML = `
                        <p><strong>${data.employee_name}</strong> (ID: ${data.employee_id})</p>
                        <p>Supprimé par: ${data.deleted_by}</p>
                        <small class="text-muted">${data.timestamp}</small>
                    `;
                    
                    historyContent.appendChild(historyItem);
                } catch (e) {
                    console.error('Error parsing log entry:', e);
                }
            });
        })
        .catch(error => {
            document.getElementById('historyContent').innerHTML = 
                '<p>Aucun historique disponible</p>';
            console.error('Error loading deletion history:', error);
        });
}*/
function openHistorySidebar() {
    // Load history content via AJAX
    fetchHistoryContent();
    
    document.getElementById('historySidebar').classList.add('open');
    document.body.style.overflow = 'hidden';
    
    // Create overlay
    const overlay = document.createElement('div');
    overlay.className = 'overlay';
    overlay.onclick = closeHistorySidebar;
    document.body.appendChild(overlay);
    overlay.style.display = 'block';
}

function closeHistorySidebar() {
    document.getElementById('historySidebar').classList.remove('open');
    document.body.style.overflow = 'auto';
    
    const overlay = document.querySelector('.overlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

function fetchHistoryContent() {
    
    fetch('getDeletionHistory.php') 
        .then(response => response.text())
        .then(data => {
            document.getElementById('historyContent').innerHTML = data;
        })
        .catch(error => {
            console.error('Error fetching history:', error);
            document.getElementById('historyContent').innerHTML = 
                '<div class="alert alert-danger">Erreur lors du chargement de l\'historique</div>';
        });
}

function searchReclamations() {
    const input = document.getElementById("searchInput1").value.toUpperCase();
    const criteria = document.querySelector('input[name="searchCriteria1"]:checked').value;
    const table = document.getElementById("reclamationTable");
    const header = table.querySelector("thead");
    const rows = table.querySelectorAll("tbody tr");
    const paginationContainer = document.getElementById("paginationContainer");
    let hasResults = false;

    for (let i = 0; i < rows.length; i++) {
        let cell;
        switch(criteria) {
            case "objet": cell = rows[i].querySelector("td:nth-child(2)"); break;
            case "priorite": cell = rows[i].querySelector("td:nth-child(3)"); break;
            case "auteur": cell = rows[i].querySelector("td:nth-child(7)"); break;
        }

        if (cell) {
            const txtValue = cell.textContent || cell.innerText;
            if (txtValue.toUpperCase().indexOf(input) > -1) {
                rows[i].style.display = "";
                hasResults = true;
            } else {
                rows[i].style.display = "none";
            }
        }
    }

    // Show/hide table header based on results
    if (header) {
        header.style.display = hasResults ? "" : "none";
    }

    // Show/hide pagination based on search
    if (paginationContainer) {
        paginationContainer.style.display = input.length > 0 ? "none" : "block";
    }

    // Show no results message if needed
    const noResultsMsg = document.querySelector(".no-results-message");
    if (!hasResults && !noResultsMsg) {
        const messageDiv = document.createElement("div");
        messageDiv.className = "alert alert-light text-center no-results-message";
        messageDiv.innerHTML = '<i class="fas fa-info-circle"></i> Aucune réclamation trouvée correspondant à votre recherche.';
        document.querySelector(".results-container").appendChild(messageDiv);
    } else if (hasResults && noResultsMsg) {
        noResultsMsg.remove();
    }
}

function filterReclamations() {
    const selectedFilter = document.querySelector('input[name="filterEtat"]:checked').value;
    const table = document.getElementById("reclamationTable");
    const header = table.querySelector("thead");
    const rows = table.querySelectorAll("tbody tr");
    let hasResults = false;

    for (let i = 0; i < rows.length; i++) {
        const stateCell = rows[i].querySelector("td:nth-child(4)"); // Etat is 4th column
        if (stateCell) {
            const state = stateCell.textContent || stateCell.innerText;
            if (selectedFilter === "all" || state === selectedFilter) {
                rows[i].style.display = "";
                hasResults = true;
            } else {
                rows[i].style.display = "none";
            }
        }
    }

    // Show/hide table header based on results
    if (header) {
        header.style.display = hasResults ? "" : "none";
    }

    // Show no results message if needed
    const noResultsMsg = document.querySelector(".no-results-message");
    if (!hasResults && !noResultsMsg) {
        const messageDiv = document.createElement("div");
        messageDiv.className = "alert alert-light text-center no-results-message";
        messageDiv.innerHTML = '<i class="fas fa-info-circle"></i> Aucune réclamation trouvée avec ce filtre.';
        document.querySelector(".results-container").appendChild(messageDiv);
    } else if (hasResults && noResultsMsg) {
        noResultsMsg.remove();
    }
}
