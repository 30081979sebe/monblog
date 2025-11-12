<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --bg-color-light: #ffffff;
            --text-color-light: #000000;
            --bg-color-dark: #121212;
            --text-color-dark: #E0E0E0;
            --primary-color: #1E88E5;
            --secondary-color: #1565C0;
            --table-hover-light: #f1f1f1;
            --table-hover-dark: #263238;
            --badge-active: #43A047;
            --badge-blocked: #E53935;
            --button-hover: #0A6EB4;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color-light);
            color: var(--text-color-light);
            transition: background 0.3s ease-in-out, color 0.3s ease-in-out;
        }

        .dark-mode {
            background-color: var(--bg-color-dark);
            color: var(--text-color-dark);
        }

        .container {
            margin-top: 30px;
        }

        .table-container {
            background: var(--bg-color-light);
            padding: 20px;
            border-radius: 10px;
            transition: background 0.3s ease-in-out;
        }

        .dark-mode .table-container {
            background: var(--bg-color-dark);
        }

        .table-hover tbody tr:hover {
            background: var(--table-hover-light);
        }

        .dark-mode .table-hover tbody tr:hover {
            background: var(--table-hover-dark);
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #2C3E50;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
            color: white;
            transition: all 0.3s ease-in-out;
            z-index: 1000;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 0;
            font-size: 1.1rem;
        }

        .sidebar a:hover {
            background: var(--secondary-color);
            border-radius: 5px;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
            transition: margin-left 0.3s ease-in-out;
        }

        /* Curseur pointer pour les lignes */
        .user-row {
            cursor: pointer;
        }

        /* Badges pour les statuts */
        .badge-active {
            background-color: var(--badge-active);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .badge-blocked {
            background-color: var(--badge-blocked);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        /* Bouton mode sombre */
        .toggle-dark-mode {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 12px;
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background 0.3s;
        }

        .toggle-dark-mode:hover {
            background: var(--button-hover);
        }

        .dark-mode .toggle-dark-mode {
            background: #FFD700;
            color: black;
        }
    </style>
</head>
<body>
    <button class="toggle-dark-mode"><i class="fas fa-moon"></i></button>

    <div class="sidebar">
        <h3>Admin Panel</h3>
        <a href="#users"><i class="fas fa-users"></i> Utilisateurs</a>
        <a href="#articles"><i class="fas fa-newspaper"></i> Articles</a>
        <a href="#categories"><i class="fas fa-folder"></i> Catégories</a>
        <a href="#notifications"><i class="fas fa-bell"></i> Notifications</a>
        <a href="#stats"><i class="fas fa-chart-bar"></i> Statistiques</a>
        <a href="<?= site_url('index.php/auth/logout') ?>" class="text-danger"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>

    <div class="container content">
        <h2 class="mb-4">Gestion des Utilisateurs</h2>
        
        <div class="mb-3">
            <input type="text" id="searchUser" class="form-control" placeholder="Rechercher par nom ou email...">
        </div>

        <div class="table-container">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL D'ACTIONS UTILISATEUR -->
    <div class="modal fade" id="userActionsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Actions Utilisateur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <p id="selectedUser"></p>
                    <button class="btn btn-warning me-2"><i class="fas fa-ban"></i> Bloquer</button>
                    <button class="btn btn-danger me-2"><i class="fas fa-trash"></i> Supprimer</button>
                    <button class="btn btn-info"><i class="fas fa-eye"></i> Voir</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            loadUsers();

            // Mode sombre activé/désactivé via jQuery
            $('.toggle-dark-mode').click(function() {
                $('body').toggleClass('dark-mode');
                const icon = $(this).find('i');
                icon.toggleClass('fa-moon fa-sun');

                if ($('body').hasClass('dark-mode')) {
                    localStorage.setItem('darkMode', 'enabled');
                } else {
                    localStorage.setItem('darkMode', 'disabled');
                }
            });

            if (localStorage.getItem('darkMode') === 'enabled') {
                $('body').addClass('dark-mode');
                $('.toggle-dark-mode i').removeClass('fa-moon').addClass('fa-sun');
            }

            // Ouvrir la boîte modale
            $(document).on("click", ".user-row", function() {
                let userName = $(this).data("user");
                $("#selectedUser").text(`Utilisateur: ${userName}`);
                $("#userActionsModal").modal("show");
            });

            // Bloquer un user
            $(document).on("click", ".btn-block-user", function() {
                let userId = $(this).data("id");
                if (!userId) return;

                if (confirm("Voulez-vous vraiment modifier le statut de cet utilisateur ?")) {
                    $.post("<?= site_url('index.php/admin/block_user') ?>", { id: userId }, function(response) {
                        if (response.success) {
                            loadUsers();
                            $("#userActionsModal").modal("hide");
                        } else {
                            alert("Erreur lors de la modification du statut.");
                        }
                    }, "json");
                }
            });

            // Recherche dynamique
            $('#searchUser').on("keyup", function() {
                let value = $(this).val().toLowerCase();
                $("#userTableBody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });

        function loadUsers() {
            $.ajax({
                url: "<?= site_url('index.php/admin/get_users') ?>",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    let usersHtml = response.map(user => `
                        <tr class="user-row" data-user="${user.username}">
                            <td>${user.id}</td>
                            <td>${user.username}</td>
                            <td>${user.email}</td>
                            <td><span class="badge ${user.statut === 'Actif' ? 'badge-active' : 'badge-blocked'}">${user.statut}</span></td>
                        </tr>`).join('');
                    $("#userTableBody").html(usersHtml);
                }
            });
        }
        
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
