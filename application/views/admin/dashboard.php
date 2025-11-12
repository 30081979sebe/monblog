<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - MonBlog</title>

  <!-- Bootstrap + FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f4f6fb;
    }

    /* Sidebar */
    .sidebar {
      width: 250px;
      background: linear-gradient(180deg, #2C3E50, #34495E);
      color: white;
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      padding: 20px;
      box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
    }

    .sidebar h3 {
      font-weight: 700;
      margin-bottom: 2rem;
      text-align: center;
      color: #00C9A7;
    }

    .sidebar a {
      color: rgba(255, 255, 255, 0.9);
      text-decoration: none;
      display: block;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 8px;
      transition: all 0.3s ease;
    }

    .sidebar a:hover, .sidebar a.active {
      background: rgba(255, 255, 255, 0.15);
      color: #00C9A7;
    }

    .content {
      margin-left: 260px;
      padding: 40px;
    }

    /* Table design */
    table {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    th {
      background: #00C9A7;
      color: white;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.9rem;
    }

    tr:hover {
      background: #f8fafc;
    }

    /* Buttons */
    .btn {
      border-radius: 8px !important;
      transition: all 0.3s ease;
    }

    .btn-success {
      background: linear-gradient(135deg, #00C9A7, #009E80);
      border: none;
    }

    .btn-primary {
      background: linear-gradient(135deg, #1565C0, #003366);
      border: none;
    }

    .btn-warning {
      color: white;
    }

    /* Modal style */
    .modal-content {
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
      background: linear-gradient(135deg, #1565C0, #00C9A7);
      color: white;
    }

    .toast-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 2000;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h3>Dashboard Admin</h3>
    <a href="#" id="tabUsers" class="active"><i class="fa fa-users me-2"></i>Utilisateurs</a>
    <a href="#" id="tabArticles"><i class="fa fa-newspaper me-2"></i>Articles</a>
    <a href="#" id="tabCategories"><i class="fa fa-folder me-2"></i>Catégories</a>
    <a href="<?= site_url('index.php/auth/logout') ?>" class="text-danger mt-3"><i class="fa fa-sign-out-alt me-2"></i>Déconnexion</a>
  </div>

  <!-- Main content -->
  <div class="content">
    <h2 class="mb-4">Bienvenue sur le Dashboard Admin</h2>
    <div id="admin-content">Chargement...</div>
  </div>

  <!-- Modal Add/Edit User -->
  <div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form id="userForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="userModalTitle">Ajouter un utilisateur</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="user_id">
          <div class="mb-3">
            <label class="form-label">Nom d'utilisateur</label>
            <input type="text" name="username" id="user_username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" id="user_email" class="form-control" required>
          </div>
          <div class="mb-3" id="password_group">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" id="user_password" class="form-control">
            <small class="text-muted">Laissez vide pour ne pas changer.</small>
          </div>
          <div class="mb-3">
            <label class="form-label">Rôle</label>
            <select name="role" id="user_role" class="form-select">
              <option value="user">Utilisateur</option>
              <option value="admin">Administrateur</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Toast container -->
  <div class="toast-container"></div>

  <!-- Bootstrap + jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- ===========================
       JAVASCRIPT DASHBOARD ADMIN
  ============================ -->
  <script>
  $(document).ready(function () {
    let userModal = new bootstrap.Modal(document.getElementById('userModal'));
    let currentMode = 'create';

    // === Toast Function ===
    function showToast(message, type = 'success') {
      const toastHTML = `
        <div class="toast align-items-center text-bg-${type} border-0 mb-2" role="alert">
          <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
          </div>
        </div>`;
      $('.toast-container').append(toastHTML);
      const toast = new bootstrap.Toast($('.toast').last()[0]);
      toast.show();
    }

    // === Load Users ===
    function loadUsers() {
      $.getJSON('<?= site_url("index.php/admin/get_users") ?>', function (users) {
        let html = `
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>👥 Gestion des utilisateurs</h3>
            <button class="btn btn-success" id="addUserBtn">
              <i class="fas fa-user-plus"></i> Ajouter
            </button>
          </div>
          <table class="table table-hover align-middle">
            <thead><tr><th>Surnom</th><th>Email</th><th>Rôle</th><th>Actions</th></tr></thead>
            <tbody>`;

        users.forEach(u => {
          html += `
            <tr>
              <td>${u.username}</td>
              <td>${u.email}</td>
              <td>${u.role ?? 'user'}</td>
              <td>
                <button class="btn btn-info btn-sm btn-edit-user" 
                        data-id="${u.id}" 
                        data-username="${u.username}" 
                        data-email="${u.email}" 
                        data-role="${u.role ?? 'user'}">
                  <i class="fa fa-pen"></i>
                </button>
                <button class="btn btn-warning btn-sm" onclick="blockUser(${u.id})"><i class="fa fa-lock"></i></button>
                <button class="btn btn-danger btn-sm" onclick="deleteUser(${u.id})"><i class="fa fa-trash"></i></button>
              </td>
            </tr>`;
        });

        html += '</tbody></table>';
        $('#admin-content').html(html);
      });
    }

    // === CRUD USERS ===
    window.deleteUser = function (id) {
      $.post('<?= site_url("index.php/admin/delete_user") ?>', { id }, function (resp) {
        const data = JSON.parse(resp);
        if (data.success) {
          showToast('Utilisateur supprimé ✅');
          loadUsers();
        }
      });
    };

    window.blockUser = function (id) {
      $.post('<?= site_url("index.php/admin/block_user") ?>', { id }, function (resp) {
        const data = JSON.parse(resp);
        if (data.success) {
          showToast('Utilisateur bloqué 🔒', 'warning');
          loadUsers();
        }
      });
    };

    // === Ajouter / Modifier utilisateur ===
    $(document)
      .on('click', '#addUserBtn', function () {
        currentMode = 'create';
        $('#userModalTitle').text('Ajouter un utilisateur');
        $('#userForm')[0].reset();
        $('#user_id').val('');
        $('#password_group').show();
        userModal.show();
      })
      .on('click', '.btn-edit-user', function () {
        currentMode = 'edit';
        $('#userModalTitle').text('Modifier un utilisateur');
        $('#user_id').val($(this).data('id'));
        $('#user_username').val($(this).data('username'));
        $('#user_email').val($(this).data('email'));
        $('#user_role').val($(this).data('role'));
        $('#user_password').val('');
        userModal.show();
      });

    // === Submit Create / Update ===
    $('#userForm').on('submit', function (e) {
      e.preventDefault();
      const url = (currentMode === 'create')
        ? '<?= site_url("index.php/admin/create_user") ?>'
        : '<?= site_url("index.php/admin/update_user") ?>';

      $.post(url, $(this).serialize(), function (resp) {
        const data = JSON.parse(resp);
        if (data.success) {
          userModal.hide();
          showToast('✅ Utilisateur sauvegardé avec succès');
          loadUsers();
        } else {
          showToast('❌ ' + data.message, 'danger');
        }
      });
    });

    // === Load Articles ===
    function loadArticles() {
      $.getJSON('<?= site_url("index.php/admin/get_articles") ?>', function (articles) {
        let html = `
          <h3>📰 Gestion des articles</h3>
          <table class="table table-hover mt-3">
            <thead><tr><th>ID</th><th>Titre</th><th>Catégorie</th><th>Date</th><th>Actions</th></tr></thead><tbody>`;
        articles.forEach(a => {
          html += `
            <tr>
              <td>${a.id}</td>
              <td>${a.titre}</td>
              <td>${a.categorie_nom ?? '-'}</td>
              <td>${a.date_creation}</td>
              <td><button class="btn btn-danger btn-sm" onclick="deleteArticle(${a.id})"><i class="fa fa-trash"></i></button></td>
            </tr>`;
        });
        html += '</tbody></table>';
        $('#admin-content').html(html);
      });
    }

    window.deleteArticle = function (id) {
      $.get('<?= site_url("index.php/admin/delete_article?id=") ?>' + id, function (resp) {
        const data = JSON.parse(resp);
        if (data.success) {
          showToast('🗑️ Article supprimé');
          loadArticles();
        }
      });
    };

    // === Load Categories ===
    function loadCategories() {
      $.getJSON('<?= site_url("index.php/admin/get_categories") ?>', function (categories) {
        let html = `
          <h3>📂 Gestion des catégories</h3>
          <form id="addCategoryForm" class="mb-3">
            <div class="row g-2">
              <div class="col-md-4"><input type="text" name="categoryName" class="form-control" placeholder="Nom de la catégorie" required></div>
              <div class="col-md-6"><input type="text" name="description" class="form-control" placeholder="Description" required></div>
              <div class="col-md-2"><button class="btn btn-success w-100">Ajouter</button></div>
            </div>
          </form>
          <table class="table table-hover">
            <thead><tr><th>ID</th><th>Nom</th><th>Description</th><th>Actions</th></tr></thead><tbody>`;

        categories.forEach(c => {
          html += `
            <tr>
              <td>${c.id}</td>
              <td>${c.nom}</td>
              <td>${c.description}</td>
              <td><button class="btn btn-danger btn-sm" onclick="deleteCategory(${c.id})"><i class="fa fa-trash"></i></button></td>
            </tr>`;
        });
        html += '</tbody></table>';
        $('#admin-content').html(html);

        $('#addCategoryForm').submit(function (e) {
          e.preventDefault();
          $.post('<?= site_url("index.php/admin/create_category") ?>', $(this).serialize(), function (resp) {
            const data = JSON.parse(resp);
            if (data.success) {
              showToast('✅ Catégorie ajoutée');
              loadCategories();
            } else {
              showToast('❌ ' + data.message, 'danger');
            }
          });
        });
      });
    }

    window.deleteCategory = function (id) {
      $.get('<?= site_url("index.php/admin/delete_category?id=") ?>' + id, function (resp) {
        const data = JSON.parse(resp);
        if (data.success) {
          showToast('🗑️ Catégorie supprimée');
          loadCategories();
        }
      });
    };

    // === Navigation ===
    $('#tabUsers').click(function () {
      $('.sidebar a').removeClass('active'); $(this).addClass('active'); loadUsers();
    });
    $('#tabArticles').click(function () {
      $('.sidebar a').removeClass('active'); $(this).addClass('active'); loadArticles();
    });
    $('#tabCategories').click(function () {
      $('.sidebar a').removeClass('active'); $(this).addClass('active'); loadCategories();
    });

    // === Chargement par défaut ===
    loadUsers();
  });
  </script>
</body>
</html>
