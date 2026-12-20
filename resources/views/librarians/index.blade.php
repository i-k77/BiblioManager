
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des bibliothécaires | BiblioManager</title>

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
            --background: #F5F3F8;
            --surface: #FFFFFF;
            --text: #342B40;
            --heading: #32105F;
            --muted: #81778D;
            --border: #E9E2F0;
            --soft: #F7F3FA;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --shadow: #32105F12;
            --success-bg: #E5F5EB;
            --success-text: #247442;
            --danger-bg: #FCE2E2;
            --danger-text: #A12E2E;
        }

        html[data-theme="dark"] {
            --background: #11101A;
            --surface: #201B2B;
            --text: #EAE4F1;
            --heading: #E8D7FA;
            --muted: #B5A9C2;
            --border: #393047;
            --soft: #2A2437;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --shadow: #00000035;
            --success-bg: #203B2D;
            --success-text: #A7E2B9;
            --danger-bg: #43232F;
            --danger-text: #FFC4D0;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            transition: background 0.3s, color 0.3s;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #17152B;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 40px;
            color: #E8D7FA;
        }

        .logo i {
            width: 25px;
            height: 25px;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #D8D1E2;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 9px;
            font-size: 14px;
            transition: background 0.2s, color 0.2s;
        }

        .sidebar nav a i {
            width: 18px;
            height: 18px;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: #54218A;
            color: white;
        }

        .logout {
            margin-top: auto;
        }

        .logout button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            border: 0;
            background: #38243F;
            color: white;
            text-align: left;
            padding: 13px 15px;
            cursor: pointer;
            border-radius: 9px;
            font-size: 14px;
            transition: background 0.2s;
        }

        .logout button:hover {
            background: #54218A;
        }

        .logout i {
            width: 18px;
            height: 18px;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        h1 {
            color: var(--heading);
            font-size: 27px;
        }

        .subtitle {
            color: var(--muted);
            margin-top: 7px;
            font-size: 14px;
        }

        .theme-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            padding: 11px 16px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: background 0.2s;
        }

        .theme-button:hover {
            background: var(--accent);
        }

        .theme-button i {
            width: 17px;
            height: 17px;
        }

        .message {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            background: var(--success-bg);
            color: var(--success-text);
            font-size: 14px;
        }

        .message i {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .error-message {
            background: var(--danger-bg);
            color: var(--danger-text);
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 18px var(--shadow);
            transition: background 0.3s, border 0.3s;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--heading);
            font-size: 19px;
            margin-bottom: 8px;
        }

        .card-title i {
            width: 21px;
            height: 21px;
        }

        .count {
            color: var(--muted);
            font-size: 13px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 16px;
            border-radius: 9px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: background 0.2s, transform 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: 0;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn i {
            width: 17px;
            height: 17px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th,
        td {
            padding: 16px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        th {
            background: var(--soft);
            color: var(--heading);
            font-weight: bold;
        }

        td {
            color: var(--text);
        }

        tbody tr {
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: var(--soft);
        }

        .actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .edit {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }

        .edit:hover {
            color: var(--primary-hover);
        }

        .edit i {
            width: 15px;
            height: 15px;
        }

        .delete {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--danger-bg);
            color: var(--danger-text);
            border: 0;
            padding: 8px 11px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            transition: opacity 0.2s;
        }

        .delete:hover {
            opacity: 0.8;
        }

        .delete i {
            width: 15px;
            height: 15px;
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 35px 20px;
        }

        .empty i {
            display: block;
            width: 35px;
            height: 35px;
            margin: 0 auto 12px;
            color: var(--muted);
        }

        @media(max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .logout {
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .theme-button {
                width: 100%;
                justify-content: center;
            }
        }

        @media(max-width: 450px) {
            .sidebar nav {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 17px;
            }

            .card-header {
                align-items: stretch;
                flex-direction: column;
            }

            .btn-primary {
                width: 100%;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">
        <i data-lucide="book-open"></i>
        BiblioManager
    </div>

    <nav>
        <a href="{{ route('dashboard') }}">
            <i data-lucide="layout-dashboard"></i>
            Tableau de bord
        </a>

        <a href="{{ route('books.index') }}">
            <i data-lucide="book"></i>
            Livres
        </a>

        <a href="{{ route('categories.index') }}">
            <i data-lucide="folder"></i>
            Catégories
        </a>

        <a href="{{ route('members.index') }}">
            <i data-lucide="users"></i>
            Adhérents
        </a>

        <a href="{{ route('librarians.index') }}" class="active">
            <i data-lucide="user-round-cog"></i>
            Bibliothécaires
        </a>

        <a href="{{ route('loans.index') }}">
            <i data-lucide="clipboard-list"></i>
            Emprunts
        </a>

        <a href="{{ route('loans.late') }}">
            <i data-lucide="clock-alert"></i>
            Retards
        </a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">
            <i data-lucide="log-out"></i>
            Déconnexion
        </button>
    </form>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Gestion des bibliothécaires</h1>
            <p class="subtitle">Gérez les comptes de votre équipe.</p>
        </div>

        <button class="theme-button" id="themeToggle" type="button">
            <i data-lucide="moon" id="themeIcon"></i>
            <span id="themeText">Mode sombre</span>
        </button>
    </header>

    @if(session('success'))
        <div class="message">
            <i data-lucide="check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="message error-message">
            <i data-lucide="alert-circle"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <section class="card">

        <div class="card-header">
            <div>
                <h2 class="card-title">
                    <i data-lucide="users"></i>
                    Liste des bibliothécaires
                </h2>

                <p class="count">
                    {{ $librarians->count() }} compte(s) enregistré(s)
                </p>
            </div>

            <a href="{{ route('librarians.create') }}" class="btn btn-primary">
                <i data-lucide="user-plus"></i>
                Ajouter un bibliothécaire
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Adresse e-mail</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($librarians as $librarian)
                        <tr>
                            <td>{{ $librarian->name }}</td>
                            <td>{{ $librarian->email }}</td>
                            <td>Bibliothécaire</td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('librarians.edit', $librarian) }}" class="edit">
                                        <i data-lucide="pencil"></i>
                                        Modifier
                                    </a>

                                    <form
                                        action="{{ route('librarians.destroy', $librarian) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce compte ?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete">
                                            <i data-lucide="trash-2"></i>
                                            Supprimer
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                <i data-lucide="users"></i>
                                Aucun bibliothécaire enregistré pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</main>

<script>
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const themeText = document.getElementById('themeText');

    function updateThemeButton() {
        const currentTheme = document.documentElement.getAttribute('data-theme');

        themeIcon.setAttribute(
            'data-lucide',
            currentTheme === 'dark' ? 'sun' : 'moon'
        );

        themeText.textContent = currentTheme === 'dark'
            ? 'Mode clair'
            : 'Mode sombre';

        lucide.createIcons();
    }

    themeToggle.addEventListener('click', function () {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('bibliomanager-theme', newTheme);

        updateThemeButton();
    });

    lucide.createIcons();
    updateThemeButton();
</script>

</body>
</html>
