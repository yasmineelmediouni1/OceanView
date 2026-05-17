<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Desserts - Ocean View</title>
    <link rel="stylesheet" href="projet.css">
</head>
<body>

    <header class="texte">
        <h1>Douceurs et Desserts</h1>
    </header>
<script>
    // On attend un tout petit peu (100 millisecondes) 
    // pour que le site s'affiche AVANT la pop-up
    setTimeout(function() {
        alert("Le vrai délice !");
    }, 100);
</script>
    <nav>
        <ul class="nav-links">
            <!-- Navigation complète liant les 5 pages -->
            <li><a href="index.php">Accueil</a></li>
            <li><a href="brunch.php">Brunch</a></li>
            <li><a href="entrée.php">Entrées</a></li>
            <li><a href="plats.php">Plats Principaux</a></li>
            <li><a href="dessert.php" style="color: #D4AF37;">Desserts</a></li>
        </ul>
    </nav>

    <main class="container">
        <div class="menu-grid">
            
            <!-- 1. JOUHARA -->
            <div class="menu-card">
                <img src="jouhara.jpeg" class="image" alt="Jouhara" width="200">
                <div class="card-info">
                    <h2 class="color">Jouhara (Pastilla au Lait)</h2>
                    <p>Feuilles de pastilla croustillantes, crème légère à la fleur d'oranger et amandes concassées.</p>
                    <h3>prix:80dhs</h3>
                </div>
            </div>
            

            <!-- 2. SALADE D'ORANGES -->
            <div class="menu-card">
                <img src="orange.jpeg" class="image" alt="Oranges à la cannelle" width="200">
                <div class="card-info">
                    <h2  class="color">Oranges à la Cannelle</h2>
                    <p>Tranches d'oranges fraîches parfumées à l'eau de rose et soupçon de cannelle.</p>
                    <h3>prix:45dhs</h3>
                </div>
            </div>
             <div class="menu-card">
                <img src="fondant.jpeg" class="image" alt="fondant au chocolat" width="200">
                <div class="card-info">
                    <h2  class="color">Fondant au chocolat </h2>
                   <p>Un fondant au chocolat intense et coulant, servi chaud avec une boule de glace à la vanille onctueuse, créant un parfait équilibre entre chaleur chocolatée et fraîcheur sucrée.
                   </p>
                    <h3>prix:45dhs</h3>
                </div>
            </div>

            <!-- 3. CORNES DE GAZELLE -->
            <div class="menu-card">
                <img src="cornes.jpeg" class="image" alt="Cornes de Gazelle" width="200">
                <div class="card-info">
                    <h2 class="color">Cornes de Gazelle</h2>
                    <p>Pâtisserie fine à la pâte d'amande et à l'eau de fleur d'oranger.</p>
                    <h3>prix:100dhs</h3>
                </div>
            </div>
            

            <!-- 5. CHEESECAKE AUX FRUITS ROUGES -->
            <div class="menu-card">
                <img src="cheesecake.jpeg" class="image" alt="Cheesecake" width="200">
                <div class="card-info">
                    <h2  class="color">Cheesecake Coulis Rouge</h2>
                    <p>Une base croustillante et une crème onctueuse nappée de fruits rouges frais.</p>
                    <h3>prix:55dhs</h3>
                </div>
            </div>

            <!-- 6. TIRAMISU -->
            <div class="menu-card">
                <img src="tiramisu.jpeg" class="image" alt="Tiramisu" width="200">
                <div class="card-info">
                    <h2  class="color">Tiramisu Maison</h2>
                    <p>Le classique italien avec son café serré et son mascarpone aérien.</p>
                    <h3>prix:75dhs</h3>
                </div>
            </div>

        </div>
    </main>

    <footer>
        <p>© 2026 Ocean View - Une fin de repas en douceur</p>
    </footer>

</body>
</html>