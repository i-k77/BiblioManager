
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            --shadow: #32105F12;
            --header: #17152B;
            --sidebar: #17152B;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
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
            --sidebar: #171325;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            transition: background .2s, color .2s;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: var(--sidebar);
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 10;
        }

        .logo {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 35px;
            padding: 5px;
        }

        .logo img {
            display: block;
            width: 190px;
            max-width: 100%;
            height: 100px;
            object-fit: contain;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #D8D1E2;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 8px;
            transition: .2s;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #54218A;
            color: white;
        }

        .sidebar a i {
            width: 19px;
            height: 19px;
            stroke-width: 1.8;
            flex-shrink: 0;
        }

        .sidebar .logout {
            margin-top: auto;
            background: #38243F;
        }

        .logout button {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .logout button i {
            width: 19px;
            height: 19px;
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
            margin-bottom: 30px;
        }

        .topbar h1 {
            color: var(--heading);
            font-size: 27px;
        }

        .topbar p {
            color: var(--muted);
            margin-top: 7px;
            font-size: 14px;
        }

        .theme-button {
            display: flex;
            align-items: center;
            gap: 9px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            padding: 11px 16px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 14px;
        }

        .theme-button:hover {
            background: var(--accent);
        }

        .theme-button i {
            width: 17px;
            height: 17px;
        }

        .section-title {
            color: var(--heading);
            font-size: 19px;
            margin-bottom: 17px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 4px 15px var(--shadow);
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: var(--accent);
            color: var(--primary);
            margin-bottom: 15px;
        }

        .stat-icon i {
            width: 23px;
            height: 23px;
            stroke-width: 1.8;
        }

        .stat-card .label {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card .number {
            font-size: 30px;
            font-weight: bold;
            color: var(--heading);
        }

        .stat-card .description {
            color: var(--muted);
            font-size: 12px;
            margin-top: 8px;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 32px;
        }

        .action-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 17px;
            background: var(--surface);
            color: var(--heading);
            border: 1px solid var(--border);
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: .2s;
        }

        .action-link:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        .action-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 9px;
            background: var(--accent);
            color: var(--primary);
            flex-shrink: 0;
        }

        .action-icon i {
            width: 19px;
            height: 19px;
            stroke-width: 1.9;
        }

        .content-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 23px;
            margin-bottom: 28px;
            box-shadow: 0 4px 15px var(--shadow);
        }

        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 15px 13px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        th {
            background: var(--table-head);
            color: var(--heading);
            font-weight: bold;
        }

        td {
            color: var(--text);
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .status.borrowed {
            background: #EDE3F7;
            color: #54218A;
        }

        .status.returned {
            background: #DDF4E5;
            color: #247442;
        }

        .status.pending {
            background: #FFF0D5;
            color: #996000;
        }

        .status.rejected {
            background: #FCE2E2;
            color: #A12E2E;
        }

        html[data-theme="dark"] .status.borrowed {
            background: #382B49;
            color: #E8D7FA;
        }

        html[data-theme="dark"] .status.returned {
            background: #214332;
            color: #B9E8C8;
        }

        html[data-theme="dark"] .status.pending {
            background: #49391F;
            color: #F5D69A;
        }

        html[data-theme="dark"] .status.rejected {
            background: #492828;
            color: #F2BABA;
        }

        .empty-message {
            text-align: center;
            color: var(--muted);
            padding: 25px;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            padding: 15px;
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .quick-actions {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .sidebar .logout {
                margin-top: 10px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .stats-grid,
            .quick-actions {
                grid-template-columns: 1fr;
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
        <span>Tableau de bord</span>
    </a>

    <a href="{{ route('books.index') }}">
        <i data-lucide="book-open"></i>
        <span>Livres</span>
    </a>

    @if(auth()->user()->isAdmin())
        <a href="{{ route('categories.index') }}">
            <i data-lucide="folder"></i>
            <span>Catégories</span>
        </a>

        <a href="{{ route('members.index') }}">
            <i data-lucide="users"></i>
            <span>Adhérents</span>
        </a>

        <a href="{{ route('librarians.index') }}">
            <i data-lucide="contact-round"></i>
            <span>Bibliothécaires</span>
        </a>
    @endif

    <a href="{{ route('loans.index') }}">
        <i data-lucide="repeat"></i>
        <span>Emprunts</span>
    </a>

    <a href="{{ route('loans.late') }}">
        <i data-lucide="clock"></i>
        <span>Retards</span>
    </a>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit" style="width:100%;border:0;background:transparent;color:white;text-align:left;padding:13px 15px;cursor:pointer;font-size:14px;">
            <i data-lucide="log-out"></i>
            <span>Déconnexion</span>
        </button>
    </form>

</aside>

<main class="main">

    <header class="topbar">
        <div>
            <h1>Tableau de bord</h1>
            <p>Bienvenue dans votre espace d'administration.</p>
        </div>

        <button class="theme-button" id="themeToggle" type="button">
            <i data-lucide="moon"></i>
            <span>Mode sombre</span>
        </button>
    </header>

    <h2 class="section-title">Vue générale</h2>

    <section class="stats-grid">

        <article class="stat-card">
            <div class="stat-icon"><i data-lucide="book-open"></i></div>
            <div class="label">Livres au catalogue</div>
            <div class="number">{{ $totalTitles }}</div>
            <div class="description">{{ $totalBooks }} exemplaires au total</div>
        </article>

        <article class="stat-card">
            <div class="stat-icon"><i data-lucide="users"></i></div>
            <div class="label">Adhérents</div>
            <div class="number">{{ $totalMembers }}</div>
            <div class="description">Adhérents enregistrés</div>
        </article>

        <article class="stat-card">
            <div class="stat-icon"><i data-lucide="book-copy"></i></div>
            <div class="label">Emprunts en cours</div>
            <div class="number">{{ $activeLoans }}</div>
            <div class="description">Emprunts actuellement actifs</div>
        </article>

        <article class="stat-card">
            <div class="stat-icon"><i data-lucide="folder"></i></div>
            <div class="label">Catégories</div>
            <div class="number">{{ $totalCategories }}</div>
            <div class="description">Catégories de livres</div>
        </article>

        <article class="stat-card">
            <div class="stat-icon"><i data-lucide="check-circle"></i></div>
            <div class="label">Livres retournés</div>
            <div class="number">{{ $returnedLoans }}</div>
            <div class="description">Emprunts retournés</div>
        </article>

        <article class="stat-card">
            <div class="stat-icon"><i data-lucide="alert-circle"></i></div>
            <div class="label">Emprunts en retard</div>
            <div class="number">{{ $lateLoans }}</div>
            <div class="description">Emprunts dépassant la date limite</div>
        </article>

    </section>

    <h2 class="section-title">Actions rapides</h2>

    <section class="quick-actions">

        <a href="{{ route('books.create') }}" class="action-link">
            <span class="action-icon"><i data-lucide="plus"></i></span>
            Ajouter un livre
        </a>

        @if(auth()->user()->isAdmin())

            <a href="{{ route('categories.create') }}" class="action-link">
                <span class="action-icon"><i data-lucide="folder-plus"></i></span>
                Ajouter une catégorie
            </a>

            <a href="{{ route('members.create') }}" class="action-link">
                <span class="action-icon"><i data-lucide="user-plus"></i></span>
                Ajouter un adhérent
            </a>

            <a href="{{ route('librarians.create') }}" class="action-link">
                <span class="action-icon"><i data-lucide="user-round-plus"></i></span>
                Ajouter un bibliothécaire
            </a>

        @endif

        <a href="{{ route('loans.create') }}" class="action-link">
            <span class="action-icon"><i data-lucide="clipboard-plus"></i></span>
            Créer un emprunt
        </a>

    </section>

    <section class="content-card">
        <h2 class="section-title">Évolution des emprunts</h2>

        <div class="chart-container">
            <canvas id="loansChart"></canvas>
        </div>
    </section>

    <section class="content-card">
        <h2 class="section-title">Derniers emprunts</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Adhérent</th>
                        <th>Date d'emprunt</th>
                        <th>Date de retour prévue</th>
                        <th>Statut</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentLoans as $loan)
                        @php
                            $statusLabels = [
                                'borrowed' => 'En cours',
                                'returned' => 'Retourné',
                                'pending' => 'En attente',
                                'rejected' => 'Refusé',
                            ];

                            $status = $loan->status ?? 'pending';
                            $memberName = $loan->member
                                ? trim(($loan->member->first_name ?? '') . ' ' . ($loan->member->last_name ?? ''))
                                : '';
                        @endphp

                        <tr>
                            <td>{{ $loan->book->title ?? 'Livre supprimé' }}</td>

                            <td>
                                {{ $memberName !== '' ? $memberName : 'Adhérent inconnu' }}
                            </td>

                            <td>
                                {{ $loan->loan_date ? \Carbon\Carbon::parse($loan->loan_date)->format('d/m/Y') : '—' }}
                            </td>

                            <td>
                                {{ $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d/m/Y') : '—' }}
                            </td>

                            <td>
                                <span class="status {{ $status }}">
                                    {{ $statusLabels[$status] ?? $status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-message">
                                Aucun emprunt enregistré pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <footer class="footer">
        © {{ date('Y') }} BiblioManager — Gestion de bibliothèque
    </footer>

</main>

<script>
    // Initialisation des icônes Lucide
    if (window.lucide) {
        lucide.createIcons();
    }

    // Gestion du thème
    const themeToggle = document.getElementById('themeToggle');

    function updateThemeButton() {
        const currentTheme = document.documentElement.getAttribute('data-theme');

        themeToggle.innerHTML = currentTheme === 'dark'
            ? '<i data-lucide="sun"></i><span>Mode clair</span>'
            : '<i data-lucide="moon"></i><span>Mode sombre</span>';

        if (window.lucide) {
            lucide.createIcons();
        }
    }

    updateThemeButton();

    themeToggle.addEventListener('click', function () {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('bibliomanager-theme', newTheme);

        updateThemeButton();

        if (window.loansChart) {
            updateChartTheme();
        }
    });

    // Graphique des emprunts
    const chartLabels = @json($chartLabels);
    const chartData = @json($chartData);

    function getChartColors() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';

        return {
            text: isDark ? '#B5A9C2' : '#81778D',
            grid: isDark ? '#393047' : '#E9E2F0',
            line: isDark ? '#BD94E7' : '#54218A',
            background: isDark ? '#382B49' : '#EDE3F7'
        };
    }

    function updateChartTheme() {
        if (!window.loansChart) return;

        const colors = getChartColors();

        window.loansChart.options.scales.x.ticks.color = colors.text;
        window.loansChart.options.scales.y.ticks.color = colors.text;
        window.loansChart.options.scales.x.grid.color = colors.grid;
        window.loansChart.options.scales.y.grid.color = colors.grid;
        window.loansChart.options.plugins.legend.labels.color = colors.text;

        window.loansChart.data.datasets[0].borderColor = colors.line;
        window.loansChart.data.datasets[0].backgroundColor = colors.background;

        window.loansChart.update();
    }

    if (window.Chart) {
        const colors = getChartColors();
        const chartCanvas = document.getElementById('loansChart');

        window.loansChart = new Chart(chartCanvas, {
            type: 'line',

            data: {
                labels: chartLabels,

                datasets: [{
                    label: 'Nombre d’emprunts',
                    data: chartData,
                    borderColor: colors.line,
                    backgroundColor: colors.background,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        labels: {
                            color: colors.text
                        }
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: colors.text
                        },
                        grid: {
                            color: colors.grid
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: colors.text,
                            precision: 0,
                            stepSize: 1
                        },
                        grid: {
                            color: colors.grid
                        }
                    }
                }
            }
        });
    }
</script>

</body>
</html>
