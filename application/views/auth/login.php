<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Agaora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6A80B9;
            --secondary-color: #155E95;
            --accent-color: #FF6B6B;
            --background-light: #F8F9FA;
            --text-dark: #343A40;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            margin: 0;
        }

        .login-card {
            background-color: white;
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            animation: fadeIn 1s ease-in-out;
        }

        .login-card h2 {
            margin-bottom: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            text-align: center;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 8px rgba(106, 128, 185, 0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(106, 128, 185, 0.3);
        }

        .text-center a {
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .text-center a:hover {
            color: var(--secondary-color);
        }

        #login-error {
            display: none;
            color: var(--accent-color);
            text-align: center;
            margin-top: 1rem;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-label {
            color: var(--text-dark);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .login-card {
                padding: 1.5rem;
                margin: 1rem;
            }

            .login-card h2 {
                font-size: 1.5rem;
            }

            .btn-primary {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Connexion</h2>
        <form id="login-form">
            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Entrez votre e-mail" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Entrez votre mot de passe" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember-me" name="remember_me">
                <label class="form-check-label" for="remember-me">Se souvenir de moi</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Connexion</button>
            <p class="text-center mt-3">
                <a href="#" class="text-muted">Mot de passe oublié ?</a>
            </p>
            <p class="text-center mt-3">
                Pas encore de compte ? <a href="<?= site_url('index.php/auth/register') ?>">Inscrivez-vous</a>
            </p>
            <div id="login-error" class="text-danger text-center mt-3">
                Erreur lors de la connexion.
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelector('#login-form').addEventListener('submit', function (e) {
            e.preventDefault(); // Empêche le rechargement de la page

            const formData = new FormData(this);

            fetch('<?= site_url('index.php/auth/handle_login') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log(data); // Log des données pour debug
                if (data.success) {
                    // Rediriger vers l'URL fournie par le serveur
                    window.location.href = data.redirect;
                } else {
                    // Afficher le message d'erreur
                    document.querySelector('#login-error').textContent = data.message;
                    document.querySelector('#login-error').style.display = 'block';
                }
            })
            .catch(error => console.error('Erreur AJAX :', error));
        });
    </script>
</body>
</html>