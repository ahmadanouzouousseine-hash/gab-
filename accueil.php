<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CNS BANK - Accueil</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:Arial, sans-serif; scroll-behavior: smooth; }
        body { background:#f5f7fa; color: #333; line-height: 1.8; }

        /* Header */
        header { background:#0B2C5D; padding:25px 80px; display:flex; justify-content:space-between; align-items:center; position:fixed; width:100%; top:0; z-index:1000; }
        .logo img { width:120px; }
        nav a { color:white; text-decoration:none; margin-left:40px; font-size:18px; }
        nav a:hover { color:#C9A24A; }

        /* Espacement des sections */
        section { padding: 120px 10%; }

        /* Hero */
        .hero { background: white; margin-top: 80px; }
        .titre-principal { font-size:65px; color:#C9A24A; text-align:center; margin-bottom:50px; text-transform:uppercase; }
        .hero-section { display:flex; align-items:center; gap: 80px; }
        .hero-content { width:50%; font-size: 22px; }
        .hero-image { width:50%; }
        .hero-image img { width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        .btn { display:inline-block; background:#C9A24A; color:white; padding:20px 45px; border-radius:10px; text-decoration:none; font-size:20px; margin-top: 30px; }

        /* Presentation */
        .presentation { display:flex; align-items:center; gap:80px; background: white; margin-top: 40px; }
        .presentation img { width:45%; border-radius:20px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        .presentation-text { width:55%; font-size: 20px; }
        .presentation-text h2 { font-size: 50px; color: #0B2C5D; margin-bottom: 25px; }

        /* Avantages / Services */
        .avantages { text-align:center; background: #f5f7fa; }
        .avantages h2 { font-size: 50px; color: #0B2C5D; margin-bottom: 60px; }
        .cards { display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:50px; }
        .card { background:white; padding:50px; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.08); }

        /* Statistiques */
        .stats { background:#0B2C5D; color:white; padding:100px 10%; display:flex; justify-content:space-around; text-align:center; }
        .stat h2 { font-size: 60px; color: #C9A24A; }
        .stat p { font-size: 20px; margin-top: 10px; }

        footer { background:#0B2C5D; color:white; text-align:center; padding:40px; font-size: 18px; }
    </style>
</head>
<body>

<header>
    <div class="logo"><img src="tes.png" alt="Logo"></div>
    <nav>
        <a href="accueil.php">Accueil</a>
        <a href="#services">Services</a>
        <a href="views/guide.php" target="_blank">Guide</a>
        <a href="views/login.php" style="border: 2px solid #C9A24A; padding: 12px 25px; border-radius: 5px;">Connexion</a>
    </nav>
</header>

<section class="hero">
    <h1 class="titre-principal">Bienvenue sur CNS BANK</h1>
    <div class="hero-section">
        <div class="hero-content">
            <p>Bienvenue dans une nouvelle ère de gestion financière. CNS BANK vous propose une expérience bancaire pensée pour votre quotidien : fluide, intuitive et hautement sécurisée. Grâce à notre plateforme de Guichet Automatique Bancaire (GAB) en ligne, vous bénéficiez d'un contrôle total sur vos finances, 24h/24 et 7j/7. Que vous souhaitiez consulter vos soldes, réaliser des transferts instantanés ou suivre vos opérations en temps réel, notre technologie de pointe vous garantit une tranquillité d'esprit absolue, où que vous soyez et en toute simplicité.</p>
            <a href="views/login.php" class="btn">Accéder à mon compte</a>
        </div>
        <div class="hero-image"><img src="bsq.jpg" alt="GAB"></div>
    </div>
</section>

<section class="presentation">
    <img src="banque.jpg" alt="Banque">
    <div class="presentation-text">
        <h2>La banque digitale à votre service</h2>
        <p>CNS BANK est la banque digitale pensée pour votre autonomie. 
        Gérez l'intégralité de vos opérations bancaires depuis une interface intuitive et performante. 
        Que vous ayez besoin d'effectuer des retraits rapides, de sécuriser vos dépôts, de réaliser des transferts de fonds immédiats ou de consulter vos soldes en temps réel, notre système vous garantit une exécution fiable et hautement sécurisée. 
        Nous avons conçu une solution qui s'adapte à votre rythme, transformant vos tâches bancaires quotidiennes en gestes simples et rapides.</p>
    </div>
</section>

<section id="services" class="avantages">
    <h2>Pourquoi choisir CNS BANK ?</h2>
    <div class="cards">
        <div class="card"><h3>Transactions sécurisées</h3><p>Toutes vos opérations sont protégées par des mécanismes avancés.</p></div>
        <div class="card"><h3>Disponibilité 24h/24</h3><p>Accédez à votre compte quand vous le souhaitez, partout.</p></div>
        <div class="card"><h3>Rapidité</h3><p>Effectuez vos opérations en quelques secondes.</p></div>
    </div>
</section>

<section class="stats">
    <div class="stat"><h2>10K+</h2><p>Clients satisfaits</p></div>
    <div class="stat"><h2>50K+</h2><p>Transactions réalisées</p></div>
    <div class="stat"><h2>99%</h2><p>Disponibilité du système</p></div>
</section>

<footer>
    <p>©️ 2026 CNS BANK - Tous droits réservés</p>
</footer>

</body>
</html>