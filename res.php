<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Connexion à la base de données
    $servername = "localhost";
    $username = "root"; // ton utilisateur MySQL
    $password = "";     // ton mot de passe MySQL (laisse vide si pas de mot de passe)
    $dbname = "resto";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Vérifier la connexion
    if ($conn->connect_error) {
        die("Connexion échouée : " . $conn->connect_error);
    }

    // Récupérer les données du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $telephone = $_POST['telephone'];
    $pref_table = $_POST['place'];
    $date = $_POST['date'];
    $heure = $_POST['heure'];
    $nb_personne = $_POST['personnes'];
    $remarque = $_POST['remarques'];

    // Préparer et exécuter la requête SQL
    $stmt = $conn->prepare("INSERT INTO reservation (nom, prenom, telephone, pref_table, date, heure, nb_personne, remarque) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssis", $nom, $prenom, $telephone, $pref_table, $date, $heure, $nb_personne, $remarque);

    if ($stmt->execute()) {
        echo "<script>alert('Réservation enregistrée avec succès !');</script>";
    } else {
        echo "<script>alert('Erreur lors de l\'enregistrement.');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Réservation - Restaurant Étoilé</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f8f4f4, #e0ece4);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 30px;
    }

    .form-container {
      background: #ffffff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.1);
      max-width: 600px;
      width: 100%;
      animation: fadeIn 0.8s ease;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #e4b95b;;
      font-size: 28px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      font-weight: 500;
      display: block;
      margin-bottom: 6px;
      color: #333;
    }

    input, select, textarea {
      width: 100%;
      padding: 12px 15px;
      border-radius: 12px;
      border: 1px solid #ccc;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    input:focus, select:focus, textarea:focus {
      border-color: #e4b95b;;
      outline: none;
      box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.15);
    }

    button {
      width: 100%;
      padding: 14px;
      border: none;
      background: linear-gradient(to right, #ecb744, #e4b95b);
      color: white;
      font-size: 16px;
      font-weight: bold;
      border-radius: 12px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    button:hover {
      background: linear-gradient(to right, #ecb744, #e4b95b);
    }

    .error {
      color: red;
      font-size: 0.9em;
      margin-top: 10px;
      text-align: center;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Réserver une table</h2>
    <form id="reservationForm" method="post" action="">
      <div class="form-group">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required>
      </div>
      <div class="form-group">
        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" required>
      </div>
      <div class="form-group">
        <label for="telephone">Téléphone :</label>
        <input type="tel" id="telephone" name="telephone" pattern="^0[1-9][0-9]{8}$" placeholder="Ex : 0612345678" required>
      </div>
      <div class="form-group">
        <label for="place">Préférence de table :</label>
        <select id="place" name="place" required>
          <option value="">-- Choisissez une option --</option>
          <option value="fenetre">Près de la fenêtre</option>
          <option value="terrasse">En terrasse</option>
          <option value="salle">Salle intérieure</option>
        </select>
      </div>
      <div class="form-group">
        <label for="date">Date :</label>
        <input type="date" id="date" name="date" required>
      </div>
      <div class="form-group">
        <label for="heure">Heure :</label>
        <input type="time" id="heure" name="heure" required>
      </div>
      <div class="form-group">
        <label for="personnes">Nombre de personnes :</label>
        <input type="number" id="personnes" name="personnes" min="1" max="20" required>
      </div>
      <div class="form-group">
        <label for="remarques">Remarques spéciales :</label>
        <textarea id="remarques" name="remarques" rows="4" placeholder="Ex : anniversaire, allergies, chaise bébé..."></textarea>
      </div>
      <button type="submit">Réserver maintenant</button>
      <p class="error" id="errorMessage"></p>
    </form>
  </div>

  <script>
    const form = document.getElementById('reservationForm');
    const errorMessage = document.getElementById('errorMessage');

    form.addEventListener('submit', function(event) {
      errorMessage.textContent = '';

      const telephone = document.getElementById('telephone').value;
      const date = document.getElementById('date').value;
      const heure = document.getElementById('heure').value;
      const personnes = parseInt(document.getElementById('personnes').value, 10);
      const now = new Date();
      const resDate = new Date(${date}T${heure});

      if (resDate <= now) {
        errorMessage.textContent = "La date et l'heure doivent être dans le futur.";
        event.preventDefault();
        return;
      }

      const phoneRegex = /^0[1-9][0-9]{8}$/;
      if (!phoneRegex.test(telephone)) {
        errorMessage.textContent = "Le numéro de téléphone est invalide.";
        event.preventDefault();
        return;
      }

      if (isNaN(personnes) || personnes < 1 || personnes > 20) {
        errorMessage.textContent = "Le nombre de personnes doit être entre 1 et 20.";
        event.preventDefault();
        return;
      }
    });
  </script>

</body>
</html>