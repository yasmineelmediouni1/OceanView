 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Menu Brunch - Ocean View</title>
    <link rel="stylesheet" href="projet.css"> 
</head><!DOCTYPE
<body>
     <header class="texte">
        <h1>Nos Formules Brunch</h1>
    </header>
<script>
    // On attend un tout petit peu (100 millisecondes) 
    // pour que le site s'affiche AVANT la pop-up
    setTimeout(function() {
        alert("It's Brunch timeee!");
    }, 100);
</script>
    <nav>
        <ul class="nav-links">
              <li><a href="index.php">Accueil</a></li>
            <li><a href="brunch.php" style="color: #D4AF37;">Brunch</a></li>
            <li><a href="entrée.php">Entrées</a></li>
            <li><a href="plats.php">Plats Principaux</a></li>
            <li><a href="dessert.php">Desserts</a></li>
        </ul>
    </nav>
    

    <main class="container">
        <div class="brunch-grid">
            
            <!-- 1. MAROCAIN BELDI -->
            <div class="brunch-card">
                <img src="beldi.jpg" class="image" alt="Brunch Beldi" width="200" >
                <div class="card-info">
                    <h2 class="color"><strong>Marocain Beldi: </strong></h2>
                    <p>L'incontournable <strong>Mssemmen</strong>, accompagné de miel, amlou, œufs au khlii et un thé traditionnel,du pain fait maison et finalement du jus d'orange frais.</p>
                    <h3>prix:60dhs</h3>
                </div>
            </div>

            <!-- 2. MAROCAIN MODERNE -->
            <div class="brunch-card">
                <img src="moderne.jpeg" class="image" alt="Brunch Moderne" width="200">
                <div class="card-info">
                    <h2 class="color">Marocain Moderne</h2>
                    <p >Omelette avec de la salade,viennoiserie au choix,jus d'orange et du café.</p>
                    <h3>prix:65dhs</h3>
                </div>
            </div>

            <!-- american -->
            <div class="brunch-card">
                <img src="american.jpeg" class="image" alt="american" width="200">
                <div class="card-info">
                    <h2 class="color">Americain</h2>
                    <p>P'tit pain fourré au choix,pancake sauce pistache avec de la fraise,jus d'orange,et une boisson chaude au choix.</p>
                    <h3>prix:75dhs</h3>
                </div>
            </div>

            <!-- le british -->
            <div class="brunch-card">
                <img src="british.jpg" class="image" alt="Brunch british" width="200">
                <div class="card-info">
                    <h2 class="color">Le British</h2>
                    <p>Pancake au nutella,bol de céréales,chocolatt chaud, omellete au legumeset des toasts d'avocat.</p>
                    <h3>prix:70dhs</h3>
                </div>
            </div>

            <!-- 5. LE JARDIN -->
            <div class="menu-card">
                <img src="special.jpeg" class="image" alt="special" width="200">
                <div class="card-info">
                    <h2 class="color">Le Jardin</h2>
                    <p>Profitez d'un brunch généreux servi sous forme de buffet, où une grande variété de mets sucrés et salés s'offre à vous.
                       Composez librement votre assiette selon vos envies parmi une sélection gourmande et diversifiée pour un moment de pur plaisir.</p>
                    <h3>prix:90dhs</h3>
                </div>
            </div>

        </div>
    </main>

    <footer>
        <p>© 2026 Ocean View -commencer votre journée avec une nouvelle touche</p>
    </footer>

</body>
</html>