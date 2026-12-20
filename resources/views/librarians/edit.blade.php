
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un bibliothécaire | BiblioManager</title>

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
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --shadow: #32105F12;
            --soft: #F7F3FA;
            --accent: #EDE3F7;
        }

        html[data-theme="dark"] {
            --background: #11101A;
            --surface: #201B2B;
            --text: #EAE4F1;
            --heading: #E8D7FA;
            --muted: #B5A9C2;
            --border: #393047;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --shadow: #00000035;
            --soft: #2A2437;
            --accent: #382B49;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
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
            overflow-y: auto;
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

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #D8D1E2;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 9px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a i {
            width: 18px;
            height: 18px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #54218A;
            color: white;
        }

        .logout {
            margin-top: auto;
            padding-top: 20px;
        }

        .logout button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 0;
            background: #38243F;
            color: white;
            text-align: left;
            padding: 13px 15px;
            cursor: pointer;
            border-radius: 9px;
            font-size: 14px;
        }

        .logout button:hover {
            background: #54218A;
        }

        .logout button i {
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

        .theme-button,
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            padding: 11px 16px;
            border-radius: 9px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .theme-button:hover,
        .btn:hover {
            border-color: var(--primary);
        }

        .theme-button i,
        .btn i {
            width: 17px;
            height: 17px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: 0;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .form-card {
            max-width: 750px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 4px 15px var(--shadow);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border);
        }

        .icon-box {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent);
            color: var(--primary);
            border-radius: 11px;
            flex-shrink: 0;
        }

        .icon-box i {
            width: 21px;
            height: 21px;
        }

        .card-header h2 {
            color: var(--heading);
            font-size: 17px;
        }

        .card-header p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .form-description {
            color: var(--muted);
            margin-bottom: 25px;
            line-height: 1.6;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            color: var(--heading);
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface);
            color: var(--text);
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--accent);
        }

        input::placeholder {
            color: var(--muted);
        }

        .help {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-top: 7px;
        }

        .error {
            color: #C0392B;
            font-size: 12px;
            margin-top: 7px;
        }

        .alert {
            background: #FCE2E2;
            color: #A12E2E;
            border-radius: 9px;
            padding: 14px 16px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .alert strong {
            display: block;
            margin-bottom: 8px;
        }

        .alert ul {
            margin-left: 20px;
        }

        .alert li + li {
            margin-top: 5px;
        }

        html[data-theme="dark"] .alert {
            background: #48272E;
            color: #FFB5B5;
        }

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .logo {
                margin-bottom: 20px;
            }

            .sidebar nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .logout {
                margin-top: 10px;
                padding-top: 10px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-card {
                padding: 20px;
            }
        }

        @media (max-width: 420px) {
            .sidebar nav {
                grid-template-columns: 1fr;
            }

            .buttons {
                flex-direction: column;
            }

            .buttons .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">
        <i data-lucide="book-open"></i>
        <span>BiblioManager</span>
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
            <i data-lucide="folders"></i>
            Catégories
        </a>

        <a href="{{ route('members.index') }}">
            <i data-lucide="users"></i>
            Adhérents
        </a>

        <a href="{{ route('librarians.index') }}" class="active">
            <i data-lucide="user-round"></i>
            Bibliothécaires
        </a>

        <a href="{{ route('loans.index') }}">
            <i data-lucide="clipboard-list"></i>
            Emprunts
        </a>

        <a href="{{ route('loans.late') }}">
            <i data-lucide="clock"></i>
            Retards
        </a>
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="logout">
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
            <h1>Modifier un bibliothécaire</h1>
            <p class="subtitle">Mettre à jour les informations du compte.</p>
        </div>

        <button type="button" class="theme-button" id="themeToggle">
            <i data-lucide="moon"></i>
            <span>Mode sombre</span>
        </button>
    </header>

    <section class="form-card">

        <div class="card-header">
            <div class="icon-box">
                <i data-lucide="user-round-pen"></i>
            </div>
            <div>
                <h2>Informations du compte</h2>
                <p>Modification du profil bibliothécaire</p>
            </div>
        </div>

        <p class="form-description">
            Modifiez les informations du compte bibliothécaire.
            Laissez les champs du mot de passe vides si vous ne souhaitez pas le changer.
        </p>

        @if ($errors->any())
            <div class="alert">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('librarians.update', $librarian) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nom complet</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $librarian->name) }}"
                    required
                    maxlength="255"
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $librarian->email) }}"
                    required
                    maxlength="255"
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Nouveau mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    autocomplete="new-password"
                >
                <small class="help">
                    Laissez vide pour conserver le mot de passe actuel.
                </small>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    minlength="8"
                    autocomplete="new-password"
                >
            </div>

            <div class="buttons">
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="save"></i>
                    Enregistrer les modifications
                </button>

                <a href="{{ route('librarians.index') }}" class="btn">
                    <i data-lucide="arrow-left"></i>
                    Annuler
                </a>
            </div>

        </form>

    </section>

</main>

<script>
    const themeButton = document.getElementById('themeToggle');

    function updateThemeButton() {
        const currentTheme = document.documentElement.getAttribute('data-theme');

        themeButton.innerHTML = currentTheme === 'dark'
            ? '<i data-lucide="sun"></i><span>Mode clair</span>'
            : '<i data-lucide="moon"></i><span>Mode sombre</span>';

        lucide.createIcons();
    }

    lucide.createIcons();
    updateThemeButton();

    themeButton.addEventListener('click', function () {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('bibliomanager-theme', newTheme);

        updateThemeButton();
    });
</script>

</body>
</html>
