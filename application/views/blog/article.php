<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $article['titre'] ?></title>

  <!-- Inclusion de jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome pour les icônes -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

  <!-- Google Fonts (Poppins) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    /* Définition des couleurs globales */
    :root {
      --primary-color: #2A3F5F;
      --secondary-color: #00C9A7;
      --accent-color: #FF6B6B;
      --background-color: #ffffff;
      --text-color: #2A3F5F;
      --light-text-color: #6C7A89;
    }

    /* Styles généraux du corps de la page */
    body {
      font-family: 'Poppins', sans-serif;
      color: var(--text-color);
      background-color: var(--background-color);
      line-height: 1.7;
    }

    /* Barre de navigation */
    .navbar {
      background: var(--primary-color);
      box-shadow: 0 2px 10px rgba(42, 63, 95, 0.1);
    }

    /* Liens de navigation */
    .nav-link {
      color: rgba(255, 255, 255, 0.9) !important;
      font-weight: 500;
      transition: all 0.3s;
    }

    .nav-link:hover {
      color: var(--secondary-color) !important;
    }

    /* En-tête de l'article avec une image de fond */
    .article-header {
      background: linear-gradient(45deg, rgba(42, 63, 95, 0.9), rgba(0, 201, 167, 0.8)),
                  url('<?= $article['image_url'] ?>');
      background-size: cover;
      padding: 8rem 0 4rem;
      margin-bottom: 3rem;
      border-bottom: 4px solid var(--secondary-color);
    }

    /* Métadonnées de l'article (temps de lecture, commentaires) */
    .article-meta {
      display: flex;
      gap: 2rem;
      margin: 2rem 0;
      padding: 1.5rem;
      background: #f8fafc;
      border-radius: 10px;
    }

    /* Contenu de l'article */
    .article-content {
      max-width: 800px;
      margin: 0 auto;
      font-size: 1.1rem;
    }

    /* Effet première lettre en grand (drop cap) */
    .drop-cap::first-letter {
      font-size: 4.5em;
      float: left;
      line-height: 0.8;
      margin: 0.1em 0.2em 0 0;
      color: var(--secondary-color);
      font-weight: 700;
    }

    /* Style de base pour la section des commentaires */
    .container.my-5 {
        max-width: 800px;
        margin: auto;
        padding: 20px;
    }

    /* Style pour chaque commentaire */
    .comment {
        background-color:rgb(63, 73, 212);
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        padding: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .comment:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .comment strong {
        color: #333;
        font-size: 1.1em;
    }

    .comment p {
        color: #666;
        margin-top: 10px;
        line-height: 1.6;
    }

    /* Style pour le formulaire de commentaire */
    #comment-content {
        border-radius: 10px;
        border: 2px solid #ddd;
        padding: 15px;
        font-size: 1em;
        margin-top: 20px;
    }

    #submit-comment {
        background-color: #007bff;
        border: none;
        border-radius: 20px;
        padding: 10px 20px;
        font-size: 1em;
        color: white;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    #submit-comment:hover {
        background-color: #0056b3;
    }

    /* Style pour le message de connexion */
    .alert.alert-info {
        background-color: #e9f5ff;
        color: #31708f;
        border-radius: 10px;
        padding: 15px;
        margin-top: 20px;
    }

    .alert.alert-info a {
        color: #31708f;
        text-decoration: underline;
    }
</style>
</head>
<body>

<!-- Barre de navigation -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="<?= site_url('index.php') ?>">
      <i class="bi bi-send me-2"></i>Agora
    </a>
  </div>
</nav>

<!-- En-tête de l'article -->
<header class="article-header text-center mt-4">
  <div class="container">
    <h1><?= $article['titre']?></h1>
    <p class="article-author">
    Écrit par <strong><?= isset($article['auteur']) ? htmlspecialchars($article['auteur']) : 'Auteur inconnu' ?></strong>
    </p>
    <p class="article-views">
    <i class="bi bi-eye"></i> <?= $article['views'] ?> vues
    </p>


  </div>
</header>

<!-- Contenu principal -->
<main class="container mt-4">
  <div class="article-meta mb-4">
    <div class="meta-item">
      <i class="fas fa-clock"></i>
      <?= ceil(str_word_count($article['contenu'])/200) ?> min de lecture
    </div>
    <div class="meta-item">
      <i class="fas fa-comments"></i>
      <?= count($comments) ?> commentaires
    </div>
  </div>

  <article class="article-content drop-cap">
    <?= $article['contenu'] ?>
  </article>

  <!-- Bouton J'aime -->
  <button class="btn btn-outline-danger like-btn" data-article-id="<?= $article['id'] ?>">
    <i class="fas fa-heart"></i> <span class="likes-count"><?= $article['likes'] ?></span>
  </button>

  <!-- Partage Reseau sociaux -->
  <div class="social-share my-5">
    <h4>Partager cet article</h4>
    <div class="d-flex gap-3">
      <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>" 
         class="btn btn-outline-primary" target="_blank">
         <i class="fab fa-facebook-f"></i>
      </a>
      <a href="https://twitter.com/intent/tweet?url=<?= urlencode(current_url()) ?>" 
         class="btn btn-outline-info" target="_blank">
         <i class="fab fa-twitter"></i>
      </a>
      <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode(current_url()) ?>" 
         class="btn btn-outline-primary" target="_blank">
         <i class="fab fa-linkedin-in"></i>
      </a>
    </div>
</main>

<section class="container my-5">
  <h3>Commentaires</h3>
  <div id="comments-list">
    <?php foreach ($comments as $comment): ?>
      <div class="comment">
        <strong><?= htmlspecialchars($comment['username']) ?></strong> :
        <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Formulaire de commentaire -->
  <?php if ($this->session->userdata('logged_in')): ?>
    <textarea id="comment-content" class="form-control" rows="3" placeholder="Ajoutez un commentaire"></textarea>
    <button id="submit-comment" class="btn btn-primary mt-3">Publier</button>
  <?php else: ?>
    <div class="alert alert-info">
      <a href="<?= site_url('index.php/auth/login') ?>">Connectez-vous</a> pour commenter
    </div>
  <?php endif; ?>
</section>

<!-- Article similaires -->
<section class="related-articles">
  <div class="container">
    <h3 class="mb-4">À lire ensuite</h3>
    <div class="row g-4">
      <?php if (!empty($related_articles)): ?>
        <?php foreach ($related_articles as $related): ?>
          <div class="col-md-4">
            <div class="related-card h-100">
              <img src="<?= $related['image_url'] ?>" class="card-img-top" alt="<?= $related['titre'] ?>">
              <div class="card-body">
                <h5 class="card-title"><?= $related['titre'] ?></h5>
                <a href="<?= site_url('index.php/blog/article/' . $related['id']) ?>" class="btn btn-link p-0 text-decoration-none">
                  Lire l'article <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-muted">Aucun article similaire pour le moment.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Pied de page -->
<footer>
  <div class="container">
    <p class="text-center">2025 Agora. Tous droits réservés.</p>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    // Gestion des commentaires
    $('#submit-comment').click(function() {
        let content = $('#comment-content').val().trim();
        let articleId = <?= $article['id']; ?>;

        if (content === '') {
            alert('Veuillez écrire un commentaire');
            return;
        }

        $.ajax({
            url: '<?= site_url("index.php/blog/add_comment") ?>',
            type: 'POST',
            data: { article_id: articleId, content: content },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#comments-list').append('<p>' + content + '</p>');
                    $('#comment-content').val('');
                } else {
                    alert(response.error);
                }
            }
        });
    });

    // Gestion des likes
    $('.like-btn').click(function() {
        let articleId = $(this).data('article-id');
        let button = $(this);
        let likeCount = button.find('.likes-count');

        $.ajax({
            url: '<?= site_url("index.php/blog/like_article") ?>',
            type: 'POST',
            data: { article_id: articleId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    likeCount.text(response.likes);
                    button.toggleClass('btn-outline-danger btn-danger');
                } else {
                    alert(response.error);
                }
            }
        });
    });
});
</script>

</body>
</html>
