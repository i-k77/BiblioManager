
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace | BiblioManager</title>

    <script>
        const savedTheme = localStorage.getItem('bibliomanager-theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * { box-sizing: border-box; }

        :root {
            --background: #F5F3F8;
            --surface: #FFFFFF;
            --text: #342B40;
            --heading: #32105F;
            --muted: #81778D;
            --border: #E9E2F0;
            --soft: #F7F3FA;
            --table-head: #F0EAF6;
            --shadow: #32105F12;
            --header: #17152B;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --returned-bg: #E1F3E9;
            --returned-text: #247747;
            --active-bg: #EDE3F7;
            --active-text: #54218A;
            --late-bg: #FCE8EC;
            --late-text: #B42345;
            --notification: #D94A68;
        }

        html[data-theme="dark"] {
            --background: #11101A;
            --surface: #201B2B;
            --text: #EAE4F1;
            --heading: #E8D7FA;
            --muted: #B5A9C2;
            --border: #393047;
            --soft: #2A2437;
            --table-head: #302840;
            --shadow: #00000035;
            --header: #171325;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --returned-bg: #183C30;
            --returned-text: #86EFAC;
            --active-bg: #382B49;
            --active-text: #D8BDF3;
            --late-bg: #451F2B;
            --late-text: #FCA5A5;
            --notification: #D94B5B;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: background .25s, color .25s;
        }

        header {
            background: var(--header);
            color: white;
            padding: 22px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 4px 18px #17152B25;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-logo {
            display: block;
            width: 170px;
            height: auto;
            max-width: 100%;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .theme-button,
        .catalog-link,
        .requests-link,
        .favorites-link,
        .profile-link {
            background: #38264F;
            color: white;
            border: 1px solid #60477C;
            padding: 11px 14px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .theme-button:hover,
        .catalog-link:hover,
        .requests-link:hover,
        .favorites-link:hover,
        .profile-link:hover {
            background: #59317E;
            transform: translateY(-2px);
        }

        .notification-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            background: #38264F;
            border: 1px solid #60477C;
            border-radius: 12px;
            color: white;
            text-decoration: none;
            transition: .2s;
        }

        .notification-link:hover {
            background: #59317E;
            transform: translateY(-2px);
        }

        .notification-link i { width: 20px; height: 20px; }

        .notification-count {
            position: absolute;
            top: -7px;
            right: -7px;
            background: var(--notification);
            color: white;
            min-width: 20px;
            height: 20px;
            padding: 0 5px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--header);
        }

        .logout {
            background: white;
            color: #32105F;
            border: none;
            padding: 12px 17px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            transition: .2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logout:hover {
            background: #EDE3F7;
            transform: translateY(-2px);
        }

        main {
            max-width: 1150px;
            margin: 38px auto;
            padding: 0 22px;
        }

        .welcome { margin-bottom: 28px; }

        .welcome h2 {
            color: var(--heading);
            font-size: 28px;
            margin: 0 0 9px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .welcome h2 i {
            width: 25px;
            height: 25px;
            color: var(--primary);
        }

        .welcome p {
            color: var(--muted);
            margin: 0;
            line-height: 1.6;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--surface);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 18px var(--shadow);
            border: 1px solid var(--border);
            border-left: 5px solid var(--primary);
            transition: .2s;
        }

        .stat-card:hover { transform: translateY(-3px); }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
        }

        .stat-card h3 {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: var(--accent);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon i { width: 21px; height: 21px; }

        .stat-card strong {
            font-size: 32px;
            color: var(--heading);
        }

        .card {
            background: var(--surface);
            padding: 26px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 5px 18px var(--shadow);
            border: 1px solid var(--border);
        }

        .card h2 {
            color: var(--heading);
            margin-top: 0;
            margin-bottom: 22px;
            font-size: 19px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card h2 i {
            width: 21px;
            height: 21px;
            color: var(--primary);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .info-item {
            background: var(--soft);
            padding: 17px;
            border-radius: 11px;
            border: 1px solid var(--border);
        }

        .info-item span {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .info-item span i {
            width: 15px;
            height: 15px;
            color: var(--primary);
        }

        .info-item strong {
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .table-container { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            background: var(--table-head);
            color: var(--heading);
            font-size: 13px;
        }

        td {
            color: var(--text);
            font-size: 14px;
        }

        tbody tr:hover { background: var(--soft); }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status i { width: 14px; height: 14px; }

        .returned {
            background: var(--returned-bg);
            color: var(--returned-text);
        }

        .active {
            background: var(--active-bg);
            color: var(--active-text);
        }

        .late {
            background: var(--late-bg);
            color: var(--late-text);
        }

        .empty {
            color: var(--muted);
            padding: 15px 0;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .empty i {
            width: 19px;
            height: 19px;
            color: var(--primary);
        }

        footer {
            text-align: center;
            color: var(--muted);
            padding: 25px;
            font-size: 13px;
        }

        @media (max-width: 1000px) {
            .header-actions { width: 100%; }
        }

        @media (max-width: 800px) {
            .stats { grid-template-columns: 1fr; }
        }

        @media (max-width: 600px) {
            header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-actions { gap: 8px; }

            .header-brand { flex-wrap: wrap; }

            .header-logo { width: 145px; }

            .info-grid { grid-template-columns: 1fr; }

            main {
                margin-top: 25px;
                padding: 0 14px;
            }

            .card { padding: 18px; }

            .welcome h2 { font-size: 23px; }

            .header-actions > a,
            .header-actions > button,
            .header-actions > form {
                flex: 1;
            }

            .header-actions > form button { width: 100%; }
        }
    </style>
</head>

<body>

<header>
    <div class="header-brand">
        <img
            src="{{ asset('images/logo.svg') }}"
            alt="Logo BiblioManager"
            class="header-logo"
        >
    </div>

    <div class="header-actions">

        <button type="button" class="theme-button" id="themeToggle">
            <i data-lucide="moon"></i>
            <span>Mode sombre</span>
        </button>

        <a href="{{ route('member.catalog') }}" class="catalog-link">
            <i data-lucide="book-open"></i>
            Catalogue
        </a>

        <a href="{{ route('member.requests') }}" class="requests-link">
            <i data-lucide="clipboard-list"></i>
            Mes demandes
        </a>

        <a href="{{ route('member.favorites') }}" class="favorites-link">
            <i data-lucide="heart"></i>
            Mes favoris
        </a>

        <a href="{{ route('member.profile.edit') }}" class="profile-link">
            <i data-lucide="user-round"></i>
            Mon profil
        </a>

        <a href="{{ route('notifications.index') }}"
           class="notification-link"
           title="Mes notifications"
           aria-label="Mes notifications">

            <i data-lucide="bell"></i>

            @if($unreadNotifications > 0)
                <span class="notification-count">
                    {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                </span>
            @endif

        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout" type="submit">
                <i data-lucide="log-out"></i>
                Déconnexion
            </button>
        </form>

    </div>
</header>

<main>

    <section class="welcome">
        <h2>
            Bonjour {{ $member->first_name }} !
            <i data-lucide="hand"></i>
        </h2>

        <p>
            Bienvenue dans votre espace adhérent.
            Voici le résumé de votre activité.
        </p>
    </section>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-top">
                <h3>Emprunts en cours</h3>
                <div class="stat-icon">
                    <i data-lucide="book-open"></i>
                </div>
            </div>
            <strong>{{ $activeLoans }}</strong>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <h3>Livres retournés</h3>
                <div class="stat-icon">
                    <i data-lucide="book-check"></i>
                </div>
            </div>
            <strong>{{ $returnedLoans }}</strong>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <h3>Emprunts en retard</h3>
                <div class="stat-icon">
                    <i data-lucide="clock-alert"></i>
                </div>
            </div>
            <strong>{{ $lateLoans }}</strong>
        </div>

    </section>

    <section class="card">
        <h2>
            <i data-lucide="user-round"></i>
            Mes informations personnelles
        </h2>

        <div class="info-grid">

            <div class="info-item">
                <span>
                    <i data-lucide="user"></i>
                    Nom complet
                </span>
                <strong>
                    {{ $member->first_name }} {{ $member->last_name }}
                </strong>
            </div>

            <div class="info-item">
                <span>
                    <i data-lucide="mail"></i>
                    Adresse e-mail
                </span>
                <strong>{{ $member->email }}</strong>
            </div>

            <div class="info-item">
                <span>
                    <i data-lucide="phone"></i>
                    Téléphone
                </span>
                <strong>{{ $member->phone ?: 'Non renseigné' }}</strong>
            </div>

            <div class="info-item">
                <span>
                    <i data-lucide="map-pin"></i>
                    Adresse
                </span>
                <strong>
                    {{ $member->address ?: 'Non renseignée' }}
                </strong>
            </div>

        </div>
    </section>

    <section class="card">
        <h2>
            <i data-lucide="history"></i>
            Historique de mes emprunts
        </h2>

        @if($loans->isEmpty())

            <p class="empty">
                <i data-lucide="book-x"></i>
                Vous n'avez aucun emprunt pour le moment.
            </p>

        @else

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Livre</th>
                            <th>Date d'emprunt</th>
                            <th>Retour prévu</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($loans as $loan)
                            <tr>
                                <td>
                                    {{ $loan->book->title ?? 'Livre supprimé' }}
                                </td>

                                <td>
                                    {{ $loan->loan_date->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $loan->due_date->format('d/m/Y') }}
                                </td>

                                <td>
                                    @if($loan->status === 'returned')
                                        <span class="status returned">
                                            <i data-lucide="check-circle"></i>
                                            Retourné
                                        </span>

                                    @elseif($loan->due_date->lt(now()->startOfDay()))
                                        <span class="status late">
                                            <i data-lucide="alert-circle"></i>
                                            En retard
                                        </span>

                                    @else
                                        <span class="status active">
                                            <i data-lucide="book-open"></i>
                                            En cours
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif
    </section>

</main>

<footer>
    © 2026 BiblioManager — Gestion intelligente de bibliothèque
</footer>

<script>
    const themeButton = document.getElementById('themeToggle');

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);

        localStorage.setItem('bibliomanager-theme', theme);

        themeButton.innerHTML = theme === 'dark'
            ? '<i data-lucide="sun"></i><span>Mode clair</span>'
            : '<i data-lucide="moon"></i><span>Mode sombre</span>';

        lucide.createIcons();
    }

    themeButton.addEventListener('click', function () {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });

    lucide.createIcons();
    applyTheme(savedTheme);
</script>

</body>
</html>
