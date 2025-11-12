<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Agora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Ajouter Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-image: url('https://source.unsplash.com/1600x900/?nature,water'); /* Image de fond */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Arial', sans-serif;
        }
        .header {
            background: rgba(0, 0, 0, 0.7); /* Fond semi-transparent */
            color: #fff;
            padding: 2rem 0;
            text-align: center;
        }
        .header h1 {
            font-size: 2.5rem;
            font-weight: 600;
        }
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.9); /* Fond semi-transparent */
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .form-container h2 {
            margin-bottom: 1.5rem;
            font-weight: 600;
            color: #333;
            text-align: center;
        }
        .form-control {
            border-radius: 5px;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            transition: border-color 0.3s ease;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
        }
        .form-label {
            font-weight: 500;
            color: #555;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 0.75rem;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .input-group {
            position: relative;
        }
        .input-group .bi {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            color: #777;
            z-index: 2;
        }
        .input-group input {
            padding-left: 40px;
        }
        .profile-picture {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .profile-picture img {
            width: 100px;
            height: 100px;
            border-radius: 50%; /* Rendre l'image ronde */
            object-fit: cover; /* Ajuster l'image sans déformation */
            border: 3px solid #007bff;
            cursor: pointer;
        }
        .profile-picture input[type="file"] {
            display: none; /* Cacher le champ de fichier */
        }
        .footer {
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
        }
        .footer a {
            color: #007bff;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- En-tête -->
    <header class="header">
        <h1>Bienvenue sur <strong>Agora</strong></h1>
        <p>Rejoignez notre communauté et partagez vos idées avec le monde.</p>
    </header>

    <!-- Formulaire d'inscription -->
    <div class="container">
        <div class="form-container">
            <h2>Inscription</h2>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error; ?></div>
            <?php endif; ?>
            <form action="/index.php/auth/register" method="POST" enctype="multipart/form-data">
                <!-- Image de profil -->
                <div class="profile-picture">
                    <label for="profile-pic">
                        <img src="https://via.placeholder.com/100" alt="Photo de profil" id="profile-pic-preview">
                    </label>
                    <input type="file" id="profile-pic" name="profile_pic" accept="image/*" onchange="previewImage(event)">
                </div>
                <!-- Nom d'utilisateur -->
                <div class="mb-4 input-group">
                    <i class="bi bi-person"></i>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Nom d'utilisateur" required>
                </div>
                <!-- Adresse e-mail -->
                <div class="mb-4 input-group">
                    <i class="bi bi-envelope"></i>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Adresse e-mail" required>
                </div>
                <!-- Mot de passe -->
                <div class="mb-4 input-group">
                    <i class="bi bi-lock"></i>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required>
                </div>
                <!-- Confirmation du mot de passe -->
                <div class="mb-4 input-group">
                    <i class="bi bi-lock"></i>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirmation du mot de passe" required>
                </div>
                <!-- Bouton d'inscription -->
                <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
            </form>
        </div>
    </div>

    <!-- Pied de page -->
    <footer class="footer">
        <p>© 2023 Agora. Tous droits réservés. <a href="/index.php/auth/login">Déjà inscrit ? Connectez-vous ici.</a></p>
    </footer>

    <!-- Script pour l'aperçu et le recadrage de l'image de profil -->
    <script>
        function previewImage(event) {
            const file = event.target.files[0]; // Récupérer le fichier sélectionné
            if (!file.type.startsWith('image/')) { // Vérifier si c'est une image
                alert('Veuillez sélectionner une image valide.');
                return;
            }

            const reader = new FileReader(); // Créer un FileReader pour lire le fichier
            reader.onload = function (e) {
                const img = new Image(); // Créer un élément image
                img.src = e.target.result; // Définir la source de l'image

                img.onload = function () {
                    const canvas = document.createElement('canvas'); // Créer un canvas pour recadrer
                    const ctx = canvas.getContext('2d');

                    // Définir la taille du canvas (carré)
                    const size = Math.min(img.width, img.height);
                    canvas.width = size;
                    canvas.height = size;

                    // Recadrer l'image au centre
                    ctx.drawImage(
                        img,
                        (img.width - size) / 2, // Position X
                        (img.height - size) / 2, // Position Y
                        size, // Largeur
                        size, // Hauteur
                        0, // Position X sur le canvas
                        0, // Position Y sur le canvas
                        size, // Largeur sur le canvas
                        size // Hauteur sur le canvas
                    );

                    // Convertir le canvas en URL et l'afficher dans l'aperçu
                    const preview = document.getElementById('profile-pic-preview');
                    preview.src = canvas.toDataURL();
                };
            };

            reader.readAsDataURL(file); // Lire le fichier comme une URL
        }
    </script>
</body>
</html>