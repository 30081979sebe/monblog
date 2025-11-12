<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Créer un Nouvel Article</title>

  <!-- Quill / Bootstrap / Emoji / Highlight -->
  <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill-emoji/dist/quill-emoji.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/styles/github.min.css">
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

  <style>
    body {
      background: linear-gradient(135deg, #0d1b2a, #1b3070);
      font-family: 'Segoe UI', sans-serif;
      color: #222;
      min-height: 100vh;
    }

    .container-article {
      max-width: 900px;
      background: #fff;
      margin: 60px auto;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      padding: 40px 50px;
      animation: fadeIn 0.6s ease-in-out;
    }

    .form-title {
      text-align: center;
      margin-bottom: 40px;
      color: #003366;
    }

    label {
      font-weight: 600;
      margin-bottom: 5px;
      display: block;
      color: #003366;
    }

    .form-control,
    select {
      border-radius: 8px;
      border: 1px solid #ccc;
      transition: all 0.3s ease;
    }

    .form-control:focus,
    select:focus {
      border-color: #1565C0;
      box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.2);
    }

    .quill-editor {
      height: 320px;
      border: 1px solid #ddd;
      border-radius: 10px;
      background: #fafafa;
      margin-bottom: 25px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #1565C0, #003366);
      border: none;
      font-weight: 600;
      padding: 12px 0;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #003366, #1565C0);
      transform: translateY(-2px);
    }

    .btn-secondary {
      border-radius: 8px;
      padding: 12px 0;
      font-weight: 600;
      background: #6c757d;
      color: white;
      transition: all 0.3s ease;
    }

    .btn-secondary:hover {
      background: #5a6268;
    }

    .upload-container {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    #cover_preview {
      max-width: 120px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.25);
      display: none;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>
  <!-- Conteneur principal -->
  <div class="container-article">
    <h1 class="form-title"><i class="bi bi-journal-text me-2"></i>Créer un Nouvel Article</h1>

    <form id="article-form" method="post" action="<?= site_url('index.php/blog/save_article') ?>">

      <!-- Champ titre -->
      <div class="form-group mb-4">
        <label for="title"><i class="bi bi-pencil me-2"></i>Titre de l'article</label>
        <input type="text" id="title" name="title" class="form-control" placeholder="Entrez le titre de l'article" required>
      </div>

      <!-- Image de couverture -->
      <div class="form-group mb-4">
        <label for="cover_image"><i class="bi bi-image me-2"></i>Image de couverture</label>
        <div class="upload-container">
          <input type="file" id="cover_image" class="form-control">
          <img id="cover_preview" src="">
        </div>
      </div>

      <!-- Sélection catégorie -->
      <div class="form-group mb-4">
        <label for="categorie_id"><i class="bi bi-list me-2"></i>Catégorie</label>
        <select name="categorie_id" id="categorie_id" class="form-control" required>
          <option value="">Chargement des catégories...</option>
        </select>
      </div>

      <!-- Éditeur Quill -->
      <div class="mb-4">
        <label for="editor"><i class="bi bi-file-text me-2"></i>Contenu de l'article</label>
        <div id="editor" class="quill-editor"></div>
        <input type="hidden" name="content" id="content">
      </div>

      <!-- Boutons -->
      <div class="d-flex flex-column gap-3 mt-4">
        <button type="submit" class="btn btn-primary">Publier l'article</button>
        <a href="<?= site_url('index.php') ?>" class="btn btn-secondary">Retour à l'accueil</a>
      </div>
    </form>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/quill-image-resize-module"></script>
  <script src="https://cdn.jsdelivr.net/npm/quill-emoji/dist/quill-emoji.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.8.0/highlight.min.js"></script>

  <script>
    $(document).ready(function () {

      /** 🟦 Upload image AJAX **/
      $("#cover_image").change(function () {
        let formData = new FormData();
        let file = this.files[0];
        if (!file) return;

        formData.append("image", file);

        $.ajax({
          url: "https://monblog.loc/index.php/imageupload/upload",
          type: "POST",
          data: formData,
          contentType: false,
          processData: false,
          success: function (response) {
            if (response.success) {
              $("#cover_preview").attr("src", response.url).fadeIn();
              $("<input>").attr({
                type: "hidden",
                name: "cover_image",
                value: response.url
              }).appendTo("#article-form");
            } else {
              alert("Erreur d'upload : " + response.error);
            }
          },
          error: function () {
            alert("Impossible d'envoyer l'image.");
          }
        });
      });

      /** 🟩 Charger les catégories **/
      $.ajax({
        url: '<?= site_url("index.php/blog/get_categories") ?>',
        method: 'GET',
        dataType: 'json',
        success: function (response) {
          $('#categorie_id').empty().append('<option value="">Sélectionnez une catégorie</option>');
          $.each(response, function (index, cat) {
            $('#categorie_id').append('<option value="' + cat.id + '">' + cat.nom + '</option>');
          });
        },
        error: function () {
          $('#categorie_id').html('<option value="">Erreur de chargement</option>');
        }
      });

      /** 🟨 Initialiser Quill **/
      const quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
          toolbar: [
            [{ font: [] }, { size: [] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ color: [] }, { background: [] }],
            [{ header: [1, 2, 3, false] }],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['blockquote', 'code-block'],
            ['emoji'],
            ['link', 'image', 'video']
          ]
        }
      });

      /** 🟪 Synchroniser le contenu avant l’envoi **/
      $("#article-form").submit(function () {
        $("#content").val(quill.root.innerHTML);
      });
    });
  </script>
</body>
</html>
