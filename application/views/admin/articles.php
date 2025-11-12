<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Gestion des Articles</title>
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
  <h1 class="mb-4">Gestion des Articles</h1>
  <div class="text-end mb-3">
    <a href="/admin/create_article" class="btn btn-primary">Ajouter un article</a>
  </div>
  <table class="table table-hover">
    <thead>
      <tr>
        <th>#</th>
        <th>Titre</th>
        <th>Catégorie</th>
        <th>Date de création</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="articles-table">
      <!-- Les articles seront chargés dynamiquement ici -->
    </tbody>
  </table>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const articlesTable = document.getElementById('articles-table');

    function loadArticles() {
        fetch('/admin/get_articles')
            .then(response => response.json())
            .then(articles => {
                articlesTable.innerHTML = '';
                articles.forEach((article, index) => {
                    const rowHTML = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${article.titre}</td>
                            <td>${article.categorie}</td>
                            <td>${article.date_creation}</td>
                            <td>
                                <a href="/admin/edit_article?id=${article.id}" class="btn btn-sm btn-warning">Modifier</a>
                                <button class="btn btn-sm btn-danger" onclick="deleteArticle(${article.id})">Supprimer</button>
                            </td>
                        </tr>
                    `;
                    articlesTable.insertAdjacentHTML('beforeend', rowHTML);
                });
            })
            .catch(error => console.error('Erreur lors du chargement des articles :', error));
    }

    function deleteArticle(id) {
        if (!confirm('Voulez-vous vraiment supprimer cet article ?')) {
            return;
        }

        fetch(`/admin/delete_article?id=${id}`, { method: 'DELETE' })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadArticles();
                } else {
                    alert('Erreur lors de la suppression de l\'article');
                }
            })
            .catch(error => console.error('Erreur lors de la suppression :', error));
    }

    loadArticles();
});
</script>
</body>
</html>
