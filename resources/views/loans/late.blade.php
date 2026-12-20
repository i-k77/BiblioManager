
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emprunts en retard | BiblioManager</title>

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
            --table-head: #F0EAF6;
            --table-hover: #F7F3FA;
            --shadow: #32105F12;
            --header: #17152B;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --danger-bg: #FCE7EC;
            --danger-text: #BE3455;
            --success: #26845B;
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
            --table-hover: #2A2437;
            --shadow: #00000035;
            --header: #171325;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --danger-bg: #492532;
            --danger-text: #F2A5B8;
            --success: #75C99B;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            transition: background 0.3s, color 0.3s;
        }

        .header {
            background: var(--header);
            color: white;
            padding: 25px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            box-shadow: 0 4px 18px #17152B25;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header h1 i {
            width: 25px;
            height: 25px;
        }

        .header p {
            color: #C8B9D9;
            font-size: 14px;
        }

        .theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            background: #38264F;
            color: white;
            border: 1px solid #60477C;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            transition: 0.2s;
        }

        .theme-toggle:hover {
            background: #59317E;
        }

        .theme-toggle i {
            width: 17px;
            height: 17px;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .back i {
            width: 18px;
            height: 18px;
        }

        .back:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--surface);
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 3px 12px var(--shadow);
            border: 1px solid var(--border);
            border-left: 5px solid var(--primary);
            transition: background 0.3s;
        }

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
            line-height: 1.5;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent);
            color: var(--primary);
            flex-shrink: 0;
        }

        .stat-icon i {
            width: 21px;
            height: 21px;
        }

        .stat-card .number {
            font-size: 30px;
            font-weight: bold;
            color: var(--heading);
        }

        .table-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 12px var(--shadow);
            overflow-x: auto;
            transition: background 0.3s;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .table-card h2 {
            font-size: 20px;
            color: var(--heading);
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .table-card h2 i {
            width: 21px;
            height: 21px;
        }

        .count {
            background: var(--accent);
            color: var(--primary);
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: var(--table-head);
            color: var(--heading);
            padding: 15px;
            text-align: left;
            font-size: 13px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            color: var(--text);
        }

        tbody tr:hover td {
            background: var(--table-hover);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--danger-bg);
            color: var(--danger-text);
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .badge i {
            width: 14px;
            height: 14px;
        }

        .late-days {
            color: var(--danger-text);
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: var(--muted);
            line-height: 1.7;
        }

        .empty-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 15px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent);
            color: var(--success);
        }

        .empty-icon i {
            width: 28px;
            height: 28px;
        }

        .empty strong {
            display: block;
            font-size: 18px;
            color: var(--success);
            margin-bottom: 10px;
        }

        @media (max-width: 600px) {
            .header {
                padding: 22px;
            }

            .header h1 {
                font-size: 21px;
            }

            .container {
                margin-top: 20px;
            }

            .table-card {
                padding: 18px;
            }

            .theme-toggle {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <div>
            <h1>
                <i data-lucide="clock-alert"></i>
                Emprunts en retard
            </h1>
            <p>Suivi des livres qui n'ont pas été retournés à temps.</p>
        </div>

        <button type="button" class="theme-toggle" id="themeToggle">
            <i data-lucide="moon"></i>
            <span>Mode sombre</span>
        </button>
    </header>

    <main class="container">

        <a href="{{ route('dashboard') }}" class="back">
            <i data-lucide="arrow-left"></i>
            Retour au tableau de bord
        </a>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <h3>Total des emprunts en retard</h3>
                    <div class="stat-icon">
                        <i data-lucide="alert-circle"></i>
                    </div>
                </div>

                <div class="number">{{ $totalLateLoans }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <h3>Total des jours de retard cumulés</h3>
                    <div class="stat-icon">
                        <i data-lucide="calendar-clock"></i>
                    </div>
                </div>

                <div class="number">
                    {{ number_format($totalLateDays, 0, ',', ' ') }}
                </div>
            </div>

        </section>

        <section class="table-card">

            <div class="table-heading">
                <h2>
                    <i data-lucide="clipboard-list"></i>
                    Liste des emprunts concernés
                </h2>

                <span class="count">
                    {{ $totalLateLoans }} emprunt(s)
                </span>
            </div>

            @if($lateLoans->isEmpty())

                <div class="empty">
                    <div class="empty-icon">
                        <i data-lucide="check-circle"></i>
                    </div>

                    <strong>Aucun emprunt en retard !</strong>
                    Tous les livres ont été retournés dans les délais.
                </div>

            @else

                <table>
                    <thead>
                        <tr>
                            <th>Adhérent</th>
                            <th>Email</th>
                            <th>Livre</th>
                            <th>Date d'échéance</th>
                            <th>Jours de retard</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($lateLoans as $loan)
                            <tr>
                                <td>
                                    {{ $loan->member->first_name ?? '' }}
                                    {{ $loan->member->last_name ?? '' }}
                                </td>

                                <td>
                                    {{ $loan->member->email ?? 'Non disponible' }}
                                </td>

                                <td>
                                    {{ $loan->book->title ?? 'Livre indisponible' }}
                                </td>

                                <td>
                                    {{ $loan->due_date->format('d/m/Y') }}
                                </td>

                                <td>
                                    <strong class="late-days">
                                        {{ (int) abs($loan->due_date->startOfDay()->diffInDays(now()->startOfDay())) }}
                                        jours
                                    </strong>
                                </td>

                                <td>
                                    <span class="badge">
                                        <i data-lucide="alert-circle"></i>
                                        En retard
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @endif

        </section>

    </main>

    <script>
        const themeToggle = document.getElementById('themeToggle');

        function updateThemeButton() {
            const currentTheme = document.documentElement.getAttribute('data-theme');

            themeToggle.innerHTML = currentTheme === 'dark'
                ? '<i data-lucide="sun"></i><span>Mode clair</span>'
                : '<i data-lucide="moon"></i><span>Mode sombre</span>';

            lucide.createIcons();
        }

        lucide.createIcons();
        updateThemeButton();

        themeToggle.addEventListener('click', function () {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('bibliomanager-theme', newTheme);

            updateThemeButton();
        });
    </script>

</body>
</html>
