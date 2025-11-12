<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Agaora - Contact</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #6A80B9;
      --secondary-color: #155E95;
      --accent-color: #FF6B6B;
      --background-light: #F8F9FA;
      --text-dark: #343A40;
      --primary-dark: #0A192F;
      --text-light: #E6F1FF;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--primary-dark);
      color: var(--text-light);
    }

    .navbar {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.5rem;
      color: white !important;
    }

    .navbar-brand i {
      color: var(--accent-color);
    }

    .contact-header {
      background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                  url('https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?ixlib=rb-4.0.3');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 100px 0;
      text-align: center;
      animation: fadeIn 1.5s ease-in-out;
    }

    .contact-header h1 {
      font-weight: 700;
      font-size: 3rem;
      margin-bottom: 1rem;
    }

    .contact-header p {
      font-size: 1.25rem;
      opacity: 0.9;
    }

    .form-floating input,
    .form-floating textarea {
      border-radius: 10px;
      border: 1px solid rgba(0, 0, 0, 0.1);
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }

    .form-floating input:focus,
    .form-floating textarea:focus {
      border-color: var(--primary-color);
      box-shadow: 0 4px 8px rgba(106, 128, 185, 0.2);
    }

    .bouton {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      border: none;
      border-radius: 10px;
      padding: 12px 24px;
      font-size: 1rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
    }

    .bouton:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(106, 128, 185, 0.3);
    }

    footer {
      background: var(--text-dark);
      color: white;
      padding: 20px 0;
      margin-top: 60px;
    }

    footer p {
      margin: 0;
      font-size: 0.9rem;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
  </style>
</head>
<body>


<header class="contact-header">
  <div class="container">
    <h1 class="display-4">Contactez-nous</h1>
    <p class="lead">Nous sommes là pour répondre à vos questions et idées créatives.</p>
  </div>
</header>

<section class="container my-5">
  <div class="row">
    <div class="col-md-8 offset-md-2">
      <form id="contactForm">
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="name" placeholder="Votre nom" required>
          <label for="name">Nom complet</label>
        </div>
        <div class="form-floating mb-3">
          <input type="email" class="form-control" id="email" placeholder="nom@example.com" required>
          <label for="email">Email</label>
        </div>
        <div class="form-floating mb-3">
          <textarea class="form-control" id="message" placeholder="Votre message" style="height: 150px" required></textarea>
          <label for="message">Message</label>
        </div>
        <button type="submit" class="bouton btn btn-primary w-100">Envoyer</button>
      </form>
      <div id="formResponse" class="mt-3"></div>
    </div>
  </div>
</section>

<footer class="text-center py-4">
  <p>&copy; 2023 Agaora. Tous droits réservés.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('contactForm');
    const formResponse = document.getElementById('formResponse');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(form);

        fetch('/blog/send_contact', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                formResponse.innerHTML = '<div class="alert alert-success">Message envoyé avec succès !</div>';
                form.reset();
            } else {
                formResponse.innerHTML = '<div class="alert alert-danger">Erreur lors de l\'envoi du message.</div>';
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
