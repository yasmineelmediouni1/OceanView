<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Plats Principaux - Ocean View</title>
    <link rel="stylesheet" href="projet.css"> 
</head>
<body>

    <header class="page-header">
        <h1 class="texte">Nos Plats de Résistance</h1>
    </header>
    <script>
    // On attend un tout petit peu (100 millisecondes) 
    // pour que le site s'affiche AVANT la pop-up
    setTimeout(function() {
        alert("Nous esperons que nos plats vous plaises ");
    }, 100);
</script>

    <nav>
        <ul class="nav-links">
            <!-- Navigation complète liant toutes les pages entre elles -->
            <li><a href="index.php">Accueil</a></li>
            <li><a href="brunch.php">Brunch</a></li>
            <li><a href="entrée.php">Entrées</a></li>
            <li><a href="plats.php" style="color: #D4AF37;">Plats Principaux</a></li>
            <li><a href="dessert.php">Desserts</a></li>
        </ul>
    </nav>

    <main class="container">
        <div class="brunch-grid">
            
            <!-- 1. COUSCOUS -->
            <div class="menu-card">
                <img src="lapin.jpg"  class="image" alt="moutarde" width="200">
                <div class="card-info">
                    <h2 class="color">Lapin à la moutarde</h2>
                    <p>Le plat emblématique,Un lapin à la moutarde tendre et savoureux, mijoté dans une sauce crémeuse à la moutarde douce et relevée, accompagné d'aromates délicats pour un goût riche et gourmand.
                    </p>
                    <h3>prix:100dhs</h3>
                </div>
            </div>

            <!-- 2. TAJINE D'AGNEAU -->
            <div class="menu-card">
                <img src="tajineagneau.jpeg" class="image" alt="Tajine Agneau" width="200">
                <div class="card-info">
                    <h2 class="color">Tajine d'Agneau aux Pruneaux</h2>
                    <p> Du <strong>BOEUF</strong> Mijoté lentement avec des amandes grillées et des pruneaux caramélisés.</p>
                    <h3>prix:120dhs</h3>
                </div>
            </div>

            <!-- 3. TAJINE DE POULET -->
            <div class="menu-card">
                <img src="friture.jpg" class="image" alt="Friture Poisson" width="200">
                <div class="card-info">
                    <h2 class="color">Friture de poisson</h2>
                    <p>Friture de poisson <strong>Méditerranéen</strong> bien frit.</p>
                    <h3>prix:110dhs</h3>
                </div>
            </div>

            <!-- 4. TANJIA MARRAKCHIA -->
            <div class="menu-card">
                <img src="tanjia.jpeg" class="image" alt="Tanjia" width="200">
                <div class="card-info">
                    <h2 class="color">Tanjia Marrakchia</h2>
                    <p>Une spécialité de boeuf cuite dans une jarre en terre avec du citron confit, pour une <strong> Viande Fondante</strong> à souhait.</p>
                    <h3>prix:160dhs</h3>
                </div>
            </div>

            <!-- 5. RFISSA -->
            <div class="menu-card">
                <img src="lasagne.jpg" class="image" alt="Rfissa"width="200">
                <div class="card-info">
                    <h2 class="color">Lasagna italienne</h2>
                    <p>Une lasagne italienne savoureuse, composée de couches de pâtes fondantes, d'une sauce à la viande hachée mijotée, de béchamel onctueuse et de fromage gratiné.
                    </p>
                    <h3>prix:110dhs</h3>
                </div>
            </div>
            <div class="menu-card">
                <img src="poisson.jpg" class="image" alt="poisson" width="200">
                <div class="card-info">
                    <h2 class="color">Pastilla au Poisson</h2>
                    <p><strong>Le chef-d'œuvre </strong>salé avec une varieté de poissons  de fruits de mer et de la vermicelle .</p>
                    <h3>prix:105dhs</h3>
                </div>
            </div>
              <div class="menu-card">
                <img src="frites.jpg" class="image" alt="poisson" width="200">
                <div class="card-info">
                    <h2 class="color">Suppléments</h2>
                    <ul>
                        <li>Frites <strong>prix:25dh/</strong></li>
                        <li>Boissons gazeuzes(au choix) <strong>prix:20dhs/</strong></li>
                         <li>Cocktails(au choix)<strong>prix:55dhs</strong></li>
                    </ul>
                    
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>© 2026 Ocean View - Cuisine Marocaine Authentique</p>
    </footer>

</body>
</html>