<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Ajouter une Catégorie</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #6c63ff;
      --secondary-color: #4CAF50;
    }
    .navbar { background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); }
    .form-container {
      max-width: 600px;
      margin: 50px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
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

<div class="form-container">
  <h1 class="mb-4">Ajouter une Catégorie</h1>
  <form id="createCategoryForm">
    <div class="mb-3">
      <label for="categoryName" class="form-label">Nom de la Catégorie</label>
      <input type="text" class="form-control" id="categoryName" placeholder="Nom de la catégorie" required>
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea class="form-control" id="description" rows="3" placeholder="Description de la catégorie" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary w-100">Ajouter la Catégorie</button>
  </form>
  <div id="formResponse" class="mt-3"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('createCategoryForm');
    const formResponse = document.getElementById('formResponse');

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      const formData = new FormData(form);

      fetch('/admin/create_category', {
          method: 'POST',
          body: formData
      })
      .then(response => response.json())
      .then(data => {
          if (data.success) {
              formResponse.innerHTML = '<div class="alert alert-success">Catégorie ajoutée avec succès !</div>';
              setTimeout(() => {
                  window.location.href = '/admin/categories';
              }, 2000);
          } else {
              formResponse.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
          }
      })
      .catch(error => {
          formResponse.innerHTML = '<div class="alert alert-danger">Erreur : ' + error.message + '</div>';
      });
  });

});
</script>
</body>
</html>
