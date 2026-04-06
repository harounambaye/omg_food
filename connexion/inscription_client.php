<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription Client</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    body {
      font-family: 'Arial', sans-serif;
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background-image: url('fond2.webp'); /* Insérez votre image de fond */
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      opacity: 0.9; /* Réduire légèrement l'opacité de l'image de fond */
    }

    .container {
      background-color: rgba(255, 255, 255, 0.95); /* Augmentation de la clarté */
      padding: 30px;
      border-radius: 10px;
      max-width: 400px;
      width: 90%; /* Réduire la largeur pour les petits écrans */
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease; /* Transition de zoom */
    }

    .container:hover {
      transform: scale(1.05); /* Zoom avant au survol */
    }

    h2 {
      text-align: center;
      color: #333;
    }

    .input-container {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
      padding: 5px;
      background-color: #f9f9f9;
    }

    .input-container i {
      padding: 10px;
      color: #888;
    }

    .input-container input {
      border: none;
      width: 100%;
      padding: 10px;
      outline: none;
      background-color: transparent;
    }

    .input-container input::placeholder {
      color: #aaa;
    }

    .input-container input:focus {
      border-color: #666;
    }

    .submit-btn {
      background-color: #28a745;
      color: white;
      border: none;
      padding: 10px;
      width: 100%;
      cursor: pointer;
      border-radius: 5px;
      font-size: 16px;
      transition: background-color 0.3s ease, transform 0.3s ease; /* Transition de zoom */
    }

    .submit-btn:hover {
      background-color: #218838;
      transform: scale(1.05); /* Zoom avant au survol */
    }

    .submit-btn:active {
      transform: scale(0.95); /* Zoom arrière lors du clic */
    }

    /* Style pour le message d'erreur */
    .error-message {
      color: red;
      text-align: center;
      margin-top: 10px;
    }

    /* Responsive styles */
    @media (max-width: 480px) {
      .container {
        padding: 20px; /* Réduire le padding pour les petits écrans */
      }

      .input-container {
        margin-bottom: 15px; /* Réduire l'espacement entre les champs */
      }
      
      h2 {
        font-size: 24px; /* Ajuster la taille du titre */
      }

      .submit-btn {
        font-size: 14px; /* Ajuster la taille du bouton */
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Inscription Client</h2>
    <form id="registrationForm" method="POST">
      
      <div class="input-container">
        <i class="fas fa-user"></i>
        <input type="text" name="nom" placeholder="Nom" required>
      </div>

      <div class="input-container">
        <i class="fas fa-user"></i>
        <input type="text" name="prenom" placeholder="Prénom" required>
      </div>

      <div class="input-container">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email" required>
      </div>

      <div class="input-container">
        <i class="fas fa-phone"></i>
        <input type="tel" name="telephone" placeholder="Téléphone" pattern="[0-9]{9}" required>
      </div>

      <div class="input-container">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Mot de passe" required>
      </div>

      <button type="submit" class="submit-btn">S'inscrire</button>

      <!-- Paragraphe pour afficher le message d'erreur -->
      <p id="message" class="error-message"></p>
    </form>
  </div>

  <script>
    const form = document.getElementById('registrationForm');
    const messageDiv = document.getElementById('message');

    form.addEventListener('submit', function(event) {
      event.preventDefault();
      
      const formData = new FormData(form);
      
      fetch('traitement_inscription.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          messageDiv.innerHTML = `<div class="success-message">${data.message}</div>`;
          setTimeout(() => {
            window.location.href = 'connexion_user.php';
          }, 2000); // Redirige après 2 secondes
        } else {
          messageDiv.innerHTML = data.message; // Affiche le message d'erreur
        }
      })
      .catch(error => {
        messageDiv.innerHTML = "Une erreur est survenue. Veuillez réessayer."; // Affiche l'erreur en cas de problème
      });
    });
  </script>
</body>
</html>
