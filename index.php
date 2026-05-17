<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Menu - Ocean View</title>
    <link rel="stylesheet" href="projet.css">
    
    <!-- Style CSS pour le formulaire d'inscription -->
    <style> .btn-inscription {
            background-color:brown;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .form-container {
            display: none; /* Caché par défaut */
            max-width: 400px;
            margin: 30px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(156, 28, 132, 0.1);
            text-align: left;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 95%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .btn-valider {
            background-color: #68b0ab;
            color: white;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }
        </style>
   
</head>
<body>
    
    <div class="texte">
        <h1>RESTAURANT OCEAN VIEW</h1>
        <p><em><strong>« Expérimenter nos plats sublimes avec une vue océanique »</strong></em></p>
    </div>

    <script>
        // Ta pop-up existante
        setTimeout(function() {
            alert("Bonjour, bienvenue dans notre site !");
        }, 100);

        // Connexion JavaScript : Affiche le formulaire au clic sur le bouton
        function afficherFormulaire() {
            document.getElementById('formInscription').style.display = 'block';
            document.getElementById('formInscription').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
    
    <nav>
        <ul class="nav-links">
            <li><a href="brunch.php">Brunch</a></li>
            <li><a href="entrée.php">Entrée</a></li>
            <li><a href="plats.php">Plats</a></li>
            <li><a href="dessert.php">Desserts</a></li>
            <!-- Le bouton qui déclenche le JavaScript -->
             <li><button class="btn-inscription" onclick="afficherFormulaire()">S'inscrire</button></li>
            
        </ul> 
        
    </nav>

    <div class="images">
        <img src="restaurant1.jpeg" alt="OCEAN VIEW" width="617">
        <img src="restaurant2.jpeg" alt="OCEAN VIEW" width="617">
    </div>
    
    <!-- Connexion HTML -> PHP : action="inscription.php" envoie les données au fichier de traitement -->
    <div id="formInscription" class="form-container">
        <h2 style="text-align: center; color: #02475e;">Créer un compte</h2>
        <form action="inscription.php" method="POST">
            <div class="form-group">
                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom" required>
            </div>
            <div class="form-group">
                <label for="prenom">Prénom :</label>
                <input type="text" id="prenom" name="prenom" required>
            </div>
            <div class="form-group">
                <label for="email">Adresse Email :</label>
                <input type="email" id="email" name="email" required>
            </div>
            <button type="submit" class="btn-valider">Valider l'inscription</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2026 Ocean View - une diversitée de plats gourmands à savourer</p>
    </footer>

</body>
</html>