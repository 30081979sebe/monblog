<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Gestion des Catégories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #6c63ff;
      --secondary-color: #4CAF50;
    }
    .navbar { background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); }
    .table thead { background-color: var(--primary-color); color: white; }
    .table tbody tr:hover { background-color: rgba(108, 99, 255, 0.1); }
    .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">
      <i class="fas fa-pencil-alt me-2"></i>Blog Admin
    </a>
  </div>
</nav>

<section class="container my-5">
  <h1 class="mb-4">Gestion des Catégories</h1>
  <div class="text-end mb-3">
    <a href="/admin/create_category" class="btn btn-primary">Ajouter une catégorie</a>
  </div>
  <table class="table table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Nom</th>
        <th>Description</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="categories-table">
      <!-- Les catégories seront chargées dynamiquement ici -->
    </tbody>
  </table>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categoriesTable = document.getElementById('categories-table');

    function loadCategories() {
        fetch('/admin/get_categories')
            .then(response => response.json())
            .then(categories => {
                categoriesTable.innerHTML = '';
                categories.forEach((category, index) => {
                    const rowHTML = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${category.name}</td>
                            <td>${category.description}</td>
                            <td>${category.article_count} articles</td>
                            <td>
                                <a href="/admin/edit_category?id=${category.id}" class="btn btn-sm btn-warning">Modifier</a>
                                <button class="btn btn-sm btn-danger" onclick="deleteCategory(${category.id})">Supprimer</button>
                            </td>
                        </tr>
                    `;
                    categoriesTable.insertAdjacentHTML('beforeend', rowHTML);
                });
            })
            .catch(error => console.error('Erreur lors du chargement des catégories :', error));
    }

    function deleteCategory(id) {
        if (!confirm('Voulez-vous vraiment supprimer cette catégorie ?')) {
            return;
        }

        fetch(`/admin/delete_category?id=${id}`, { method: 'DELETE' })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadCategories();
                } else {
                    alert('Erreur lors de la suppression de la catégorie');
                }
            })
            .catch(error => console.error('Erreur lors de la suppression :', error));
    }

    loadCategories();
});
</script>
</body>
</html>
