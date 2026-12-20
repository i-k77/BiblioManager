
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes demandes | BiblioManager</title>

    <script>
        const savedTheme = localStorage.getItem('bibliomanager-theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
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
            --table-head: #F0EAF6;
            --shadow: #32105F12;
            --header: #17152B;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;

            --pending-bg: #FFF1CC;
            --pending-text: #956000;
            --accepted-bg: #DDF4E5;
            --accepted-text: #237344;
            --rejected-bg: #FBE1E7;
            --rejected-text: #A52E4A;
        }

        [data-theme="dark"] {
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

            --pending-bg: #49391F;
            --pending-text: #F5D58A;
            --accepted-bg: #203D30;
            --accepted-text: #A4E0B8;
            --rejected-bg: #482633;
            --rejected-text: #F0A9BA;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            margin: 0;
            padding: 30px;
            color: var(--text);
            transition: background 0.3s, color 0.3s;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .topbar {
            background: var(--header);
            color: white;
            padding: 22px 5%;
            margin: -30px -30px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 4px 18px #17152B25;
        }

        .topbar-logo {
            display: block;
            width: 170px;
            max-width: 100%;
            height: auto;
            border-radius: 9px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .theme-btn,
        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #38264F;
            color: white;
            border: 1px solid #60477C;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: 0.2s;
        }

        .theme-btn:hover,
        .back-link:hover {
            background: #59317E;
        }

        h1 {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--heading);
            margin-bottom: 8px;
            font-size: 27px;
        }

        h1 i {
            width: 27px;
            height: 27px;
        }

        .subtitle {
            color: var(--muted);
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .card {
            background: var(--surface);
            padding: 22px;
            border-radius: 14px;
            margin-top: 25px;
            box-shadow: 0 4px 15px var(--shadow);
            border: 1px solid var(--border);
            border-top: 4px solid var(--primary);
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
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

        tbody tr:hover {
            background: var(--soft);
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status i {
            width: 14px;
            height: 14px;
        }

        .pending {
            background: var(--pending-bg);
            color: var(--pending-text);
        }

        .accepted {
            background: var(--accepted-bg);
            color: var(--accepted-text);
        }

        .rejected {
            background: var(--rejected-bg);
            color: var(--rejected-text);
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: var(--muted);
        }

        .empty i {
            display: block;
            width: 40px;
            height: 40px;
            margin: 0 auto 12px;
            color: var(--primary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            background: var(--primary);
            color: white;
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn:hover {
            background: var(--primary-hover);
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .topbar {
                margin: -15px -15px 25px;
                padding: 18px 15px;
            }

            .topbar-logo {
                width: 145px;
            }

            .topbar-actions {
                width: 100%;
            }

            .theme-btn,
            .back-link {
                flex: 1;
            }

            .card {
                padding: 14px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <img
        src="{{ asset('images/logo.svg') }}"
        alt="Logo BiblioManager"
        class="topbar-logo"
    >

    <div class="topbar-actions">
        <button type="button" class="theme-btn" id="themeToggle">
            <i data-lucide="moon"></i>
            <span>Mode sombre</span>
        </button>

        <a href="{{ route('member.dashboard') }}" class="back-link">
            <i data-lucide="arrow-left"></i>
            Mon espace
        </a>
    </div>
</header>

<div class="container">

    <h1>
        <i data-lucide="book-open"></i>
        Mes demandes d'emprunt
    </h1>

    <p class="subtitle">
        Consultez l'état de vos demandes d'emprunt.
    </p>

    <div class="card">

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Date de demande</th>
                        <th>Retour prévu</th>
                        <th>Statut</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($requests as $request)

                        <tr>
                            <td>
                                {{ $request->book->title ?? 'Livre supprimé' }}
                            </td>

                            <td>
                                {{ $request->loan_date->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $request->due_date
                                    ? $request->due_date->format('d/m/Y')
                                    : 'Non défini' }}
                            </td>

                            <td>
                                @if($request->status === 'pending')
                                    <span class="status pending">
                                        <i data-lucide="clock"></i>
                                        En attente
                                    </span>
                                @elseif($request->status === 'borrowed')
                                    <span class="status accepted">
                                        <i data-lucide="check-circle"></i>
                                        Acceptée
                                    </span>
                                @elseif($request->status === 'rejected')
                                    <span class="status rejected">
                                        <i data-lucide="x-circle"></i>
                                        Refusée
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="empty">
                                <i data-lucide="inbox"></i>
                                Vous n'avez aucune demande d'emprunt.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

    <a href="{{ route('member.dashboard') }}" class="btn">
        <i data-lucide="arrow-left"></i>
        Retour à mon espace
    </a>

</div>

<script>
    const themeButton = document.getElementById('themeToggle');

    function updateThemeButton() {
        const currentTheme = document.documentElement.getAttribute('data-theme');

        themeButton.innerHTML = currentTheme === 'dark'
            ? '<i data-lucide="sun"></i><span>Mode clair</span>'
            : '<i data-lucide="moon"></i><span>Mode sombre</span>';

        lucide.createIcons();
    }

    themeButton.addEventListener('click', function () {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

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
