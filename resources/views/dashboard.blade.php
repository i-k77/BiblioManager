


<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord | BiblioManager</title>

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
            --table-head: #F0EAF6;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --shadow: 0 5px 20px rgba(50, 16, 95, .07);
        }

        html[data-theme="dark"] {
            --bg: #11101A;
            --surface: #201B2B;
            --text: #EAE4F1;
            --heading: #E8D7FA;
            --muted: #B5A9C2;
            --border: #393047;
            --soft: #2A2437;
            --table-head: #302840;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --shadow: 0 5px 20px rgba(0, 0, 0, .2);
        }

        body {
            min-height: 100vh;
            display: flex;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, sans-serif;
            transition: background .2s, color .2s;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            padding: 28px 18px;
            background: #17152B;
            color: white;
            flex-shrink: 0;
        }

        .logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo img {
            width: 155px;
            max-width: 100%;
            height: auto;
        }

        .sidebar a,
        .sidebar button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            margin-bottom: 7px;
            border: none;
            border-radius: 10px;
            background: transparent;
            color: #D8D1E2;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            text-align: left;
        }

        .sidebar a:hover,
        .sidebar a.active,
        .sidebar button:hover {
            background: linear-gradient(100deg, #6032D9, #8038F5);
            color: white;
            box-shadow: 0 5px 15px #7139E533;
        }

        .sidebar i {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .sidebar form {
            margin-top: 12px;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        h1 {
            color: var(--heading);
            font-size: 28px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .theme-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 16px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            color: var(--text);
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .theme-button:hover {
            border-color: var(--primary);
        }

        .theme-button i {
            width: 17px;
            height: 17px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-top: 28px;
        }

        .card {
            padding: 24px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }

        .card h3 {
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
        }

        .card-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--accent);
            color: var(--primary);
        }

        .card-icon i {
            width: 21px;
            height: 21px;
        }

        .card p {
            color: var(--heading);
            font-size: 30px;
            font-weight: 700;
        }

        .section {
            margin-top: 30px;
            padding: 25px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: var(--shadow);
        }

        .section h2 {
            color: var(--heading);
            font-size: 19px;
            margin-bottom: 12px;
        }

        .empty-state {
            padding: 25px 10px;
            text-align: center;
            color: var(--muted);
        }

        .empty-state i {
            width: 35px;
            height: 35px;
            margin-bottom: 12px;
            color: var(--primary);
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 215px;
            }

            .main {
                padding: 25px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
            }

            .sidebar a {
                display: inline-flex;
                width: auto;
                margin-right: 4px;
            }

            .main {
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">
        <img src="{{ asset('images/logo.svg') }}" alt="Logo BiblioManager">
    </div>

    <a href="{{ route('dashboard') }}" class="active">
        <i data-lucide="layout-dashboard"></i>
        Tableau de bord
    </a>

    <a href="{{ route('books.index') }}">
        <i data-lucide="book-open"></i>
        Livres
    </a>

    @if(auth()->user()->isAdmin())
        <a href="{{ route('categories.index') }}">
            <i data-lucide="folder"></i>
            Catégories
        </a>

        <a href="{{ route('members.index') }}">
            <i data-lucide="users"></i>
            Adhérents
        </a>

        <a href="{{ route('librarians.index') }}">
            <i data-lucide="contact"></i>
            Bibliothécaires
        </a>
    @endif

    <a href="{{ route('loans.index') }}">
        <i data-lucide="repeat"></i>
        Emprunts
    </a>

    <a href="{{ route('loans.late') }}">
        <i data-lucide="clock"></i>
        Retards
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">
            <i data-lucide="log-out"></i>
            Déconnexion
        </button>
    </form>

</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Tableau de bord</h1>
            <p class="subtitle">
                Bienvenue dans votre espace de gestion de bibliothèque.
            </p>
        </div>

        <button type="button" class="theme-button" id="themeToggle">
            <i data-lucide="moon"></i>
            <span>Mode sombre</span>
        </button>
    </div>

    <div class="cards">

        <div class="card">
            <div class="card-top">
                <h3>Total des livres</h3>
                <div class="card-icon">
                    <i data-lucide="book-open"></i>
                </div>
            </div>
            <p>0</p>
        </div>

        <div class="card">
            <div class="card-top">
                <h3>Adhérents</h3>
                <div class="card-icon">
                    <i data-lucide="users"></i>
                </div>
            </div>
            <p>0</p>
        </div>

        <div class="card">
            <div class="card-top">
                <h3>Emprunts en cours</h3>
                <div class="card-icon">
                    <i data-lucide="repeat"></i>
                </div>
            </div>
            <p>0</p>
        </div>

    </div>

    <section class="section">
        <h2>Activité récente</h2>

        <div class="empty-state">
            <i data-lucide="clipboard-list"></i>
            <p>Les derniers emprunts et retours apparaîtront ici.</p>
        </div>
    </section>

</main>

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
