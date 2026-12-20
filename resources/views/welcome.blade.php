
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioManager - Accueil</title>

    <script>
        const savedTheme = localStorage.getItem('bibliomanager-theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #F5F3F8;
            --surface: #FFFFFF;
            --text: #342B40;
            --heading: #32105F;
            --muted: #81778D;
            --border: #E9E2F0;
            --soft: #F7F3FA;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --shadow: rgba(50, 16, 95, .07);
            --header: #17152B;
        }

        html[data-theme="dark"] {
            --bg: #11101A;
            --surface: #201B2B;
            --text: #EAE4F1;
            --heading: #E8D7FA;
            --muted: #B5A9C2;
            --border: #393047;
            --soft: #2A2437;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --shadow: rgba(0, 0, 0, .2);
            --header: #17152B;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            transition: background .2s, color .2s;
        }

        header {
            background: var(--header);
            color: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 23px;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }

        .brand i {
            width: 27px;
            height: 27px;
            color: #C5A1ED;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 23px;
            flex-wrap: wrap;
        }

        nav a {
            color: #E8E1F0;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        nav a:hover {
            color: #C5A1ED;
        }

        .theme-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 13px;
            border: 1px solid #514267;
            border-radius: 9px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-size: 13px;
        }

        .theme-button i {
            width: 17px;
            height: 17px;
        }

        .hero {
            min-height: 430px;
            padding: 95px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background:
                radial-gradient(circle at top right, var(--accent), transparent 45%),
                linear-gradient(135deg, var(--bg), var(--surface));
        }

        .hero-content {
            max-width: 800px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            margin-bottom: 25px;
            border-radius: 30px;
            background: var(--accent);
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
        }

        .hero-label i {
            width: 16px;
            height: 16px;
        }

        .hero h2 {
            color: var(--heading);
            font-size: clamp(32px, 5vw, 48px);
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero p {
            color: var(--muted);
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 25px;
            border-radius: 10px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: .2s;
        }

        .btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        .btn i {
            width: 18px;
            height: 18px;
        }

        .features {
            padding: 65px 8%;
            text-align: center;
        }

        .section-label {
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .features h2 {
            margin-bottom: 15px;
            font-size: 30px;
            color: var(--heading);
        }

        .features-intro {
            color: var(--muted);
            margin-bottom: 38px;
            line-height: 1.7;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
            text-align: left;
        }

        .card {
            background: var(--surface);
            color: var(--text);
            padding: 28px 24px;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 4px 18px var(--shadow);
            transition: transform .2s, border-color .2s;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            border-radius: 13px;
            background: var(--accent);
            color: var(--primary);
        }

        .feature-icon i {
            width: 24px;
            height: 24px;
        }

        .card h3 {
            margin-bottom: 12px;
            color: var(--heading);
            font-size: 17px;
        }

        .card p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        footer {
            background: var(--header);
            color: #D8D1E2;
            text-align: center;
            padding: 25px 15px;
            font-size: 13px;
        }

        @media (max-width: 700px) {
            header {
                justify-content: center;
                text-align: center;
            }

            nav {
                justify-content: center;
                gap: 15px;
            }

            .hero {
                padding: 70px 20px;
            }

            .features {
                padding: 50px 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="/" class="brand">
        <i data-lucide="book-open"></i>
        BiblioManager
    </a>

    <nav>
        <a href="/">Accueil</a>
        <a href="#features">Fonctionnalités</a>
        <a href="#contact">Contact</a>

        <a href="{{ route('login') }}">Connexion</a>

        <button type="button" class="theme-button" id="themeToggle">
            <i data-lucide="moon"></i>
            <span>Mode sombre</span>
        </button>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">

        <div class="hero-label">
            <i data-lucide="library"></i>
            Votre espace bibliothèque
        </div>

        <h2>Bienvenue dans BiblioManager</h2>

        <p>
            Votre bibliothèque, mieux organisée.<br>
            Gérez facilement les livres, les adhérents,
            les emprunts et les retours.
        </p>

        <a href="#features" class="btn">
            Découvrir nos fonctionnalités
            <i data-lucide="arrow-right"></i>
        </a>

    </div>
</section>

<section class="features" id="features">

    <p class="section-label">BiblioManager</p>

    <h2>Nos fonctionnalités</h2>

    <p class="features-intro">
        Tous les outils nécessaires pour une gestion simple
        et efficace de votre bibliothèque.
    </p>

    <div class="cards">

        <div class="card">
            <div class="feature-icon">
                <i data-lucide="book-open"></i>
            </div>
            <h3>Gestion des livres</h3>
            <p>
                Ajoutez, modifiez et consultez les livres disponibles
                dans votre bibliothèque.
            </p>
        </div>

        <div class="card">
            <div class="feature-icon">
                <i data-lucide="tags"></i>
            </div>
            <h3>Catégories</h3>
            <p>
                Organisez les livres selon leurs différentes
                catégories.
            </p>
        </div>

        <div class="card">
            <div class="feature-icon">
                <i data-lucide="users"></i>
            </div>
            <h3>Adhérents</h3>
            <p>
                Gérez les informations des membres
                de la bibliothèque.
            </p>
        </div>

        <div class="card">
            <div class="feature-icon">
                <i data-lucide="clipboard-list"></i>
            </div>
            <h3>Emprunts</h3>
            <p>
                Suivez les emprunts, les retours
                et les échéances.
            </p>
        </div>

    </div>
</section>

<footer id="contact">
    © 2026 BiblioManager - Tous droits réservés
</footer>

<script>
    const themeToggle = document.getElementById('themeToggle');

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('bibliomanager-theme', theme);

        themeToggle.innerHTML = theme === 'dark'
            ? '<i data-lucide="sun"></i><span>Mode clair</span>'
            : '<i data-lucide="moon"></i><span>Mode sombre</span>';

        lucide.createIcons();
    }

    applyTheme(savedTheme);

    themeToggle.addEventListener('click', () => {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });

    lucide.createIcons();
</script>

</body>
</html>
