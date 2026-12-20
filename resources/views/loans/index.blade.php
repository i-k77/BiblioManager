
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des emprunts | BiblioManager</title>

    <script>
        const savedTheme = localStorage.getItem('bibliomanager-theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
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
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --input: #FFFFFF;

            --success-bg: #E5F5EA;
            --success-text: #25613B;
            --error-bg: #FCE8EB;
            --error-text: #9F2336;

            --borrowed-bg: #E5E9FA;
            --borrowed-text: #493A91;
            --returned-bg: #E5F5EA;
            --returned-text: #25613B;
            --late-bg: #FCE8EB;
            --late-text: #A52D43;
            --pending-bg: #FFF2D8;
            --pending-text: #8B5C13;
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
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --input: #2A2437;

            --success-bg: #203D30;
            --success-text: #B8E8C8;
            --error-bg: #482630;
            --error-text: #FFC4CE;

            --borrowed-bg: #302B50;
            --borrowed-text: #D0C4FF;
            --returned-bg: #203D30;
            --returned-text: #B8E8C8;
            --late-bg: #482630;
            --late-text: #FFC4CE;
            --pending-bg: #49391F;
            --pending-text: #F6D99B;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            margin: 0;
            padding: 30px;
            color: var(--text);
            min-height: 100vh;
            transition: background 0.3s, color 0.3s;
        }

        .container {
            max-width: 1400px;
            margin: auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 25px;
        }

        .top-left {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .page-heading h1 {
            color: var(--heading);
            font-size: 27px;
            margin-bottom: 7px;
        }

        h2 {
            color: var(--heading);
            font-size: 19px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--primary);
            color: white;
            padding: 11px 15px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn:hover {
            background: var(--primary-hover);
        }

        .btn i,
        .back-btn i,
        .theme-toggle i {
            width: 16px;
            height: 16px;
        }

        .back-btn,
        .theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--surface);
            color: var(--text);
            padding: 11px 15px;
            border: 1px solid var(--border);
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .back-btn:hover,
        .theme-toggle:hover {
            background: var(--accent);
        }

        .success,
        .error {
            padding: 14px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .success {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .error {
            background: var(--error-bg);
            color: var(--error-text);
        }

        .error div + div {
            margin-top: 5px;
        }

        .table-card,
        .filters {
            background: var(--surface);
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px var(--shadow);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 12px;
        }

        .section-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent);
            color: var(--primary);
            border-radius: 10px;
            flex-shrink: 0;
        }

        .section-icon i {
            width: 20px;
            height: 20px;
        }

        .section-description {
            color: var(--muted);
            margin-bottom: 17px;
            font-size: 13px;
            line-height: 1.5;
        }

        .result-count {
            color: var(--muted);
            margin: 0 0 15px;
            font-size: 13px;
        }

        .filters {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filters input,
        .filters select {
            padding: 12px 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 13px;
            outline: none;
            background: var(--input);
            color: var(--text);
        }

        .filters input:focus,
        .filters select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--accent);
        }

        .filters input {
            flex: 1;
            min-width: 220px;
        }

        .filters select {
            min-width: 180px;
        }

        .reset {
            background: var(--muted);
        }

        .reset:hover {
            background: var(--heading);
        }

        .table-container {
            overflow-x: auto;
            border-radius: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th,
        td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        th {
            background: var(--table-head);
            color: var(--heading);
            white-space: nowrap;
            font-size: 12px;
        }

        td {
            color: var(--text);
        }

        tbody tr:hover td {
            background: var(--soft);
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .edit {
            background: #7652A5;
        }

        .edit:hover {
            background: #62418D;
        }

        .delete,
        .reject {
            background: #B94359;
        }

        .delete:hover,
        .reject:hover {
            background: #963348;
        }

        .approve {
            background: #39835A;
        }

        .approve:hover {
            background: #2D6B48;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status i {
            width: 13px;
            height: 13px;
        }

        .borrowed {
            background: var(--borrowed-bg);
            color: var(--borrowed-text);
        }

        .returned {
            background: var(--returned-bg);
            color: var(--returned-text);
        }

        .late {
            background: var(--late-bg);
            color: var(--late-text);
        }

        .pending {
            background: var(--pending-bg);
            color: var(--pending-text);
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: var(--muted);
        }

        .empty i {
            display: block;
            width: 30px;
            height: 30px;
            margin: 0 auto 10px;
            color: var(--muted);
        }

        @media (max-width: 700px) {
            body {
                padding: 16px;
            }

            .top {
                align-items: stretch;
                flex-direction: column;
            }

            .top-left {
                align-items: flex-start;
                flex-direction: column;
            }

            .top-actions {
                width: 100%;
            }

            .top-actions > * {
                flex: 1;
            }

            .filters {
                flex-direction: column;
                align-items: stretch;
            }

            .filters input,
            .filters select,
            .filters button,
            .filters a {
                width: 100%;
            }

            .table-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="top">
        <div class="top-left">

            <a href="{{ route('dashboard') }}" class="back-btn">
                <i data-lucide="arrow-left"></i>
                Tableau de bord
            </a>

            <div class="page-heading">
                <h1>Gestion des emprunts</h1>
                <p class="subtitle">
                    Consultez et gérez les emprunts de la bibliothèque.
                </p>
            </div>

        </div>

        <div class="top-actions">
            <button type="button" class="theme-toggle" id="theme-toggle">
                <i data-lucide="moon"></i>
                <span>Mode sombre</span>
            </button>

            <a href="{{ route('loans.create') }}" class="btn">
                <i data-lucide="plus"></i>
                Nouvel emprunt
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- DEMANDES EN ATTENTE -->
    <section class="table-card">

        <div class="section-header">
            <div class="section-icon">
                <i data-lucide="clipboard-list"></i>
            </div>
            <h2>Demandes d'emprunt en attente</h2>
        </div>

        <p class="section-description">
            Consultez les demandes des adhérents et acceptez-les ou refusez-les.
        </p>

        <p class="result-count">
            {{ $pendingLoans->count() }} demande(s) en attente.
        </p>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Livre</th>
                        <th>Adhérent</th>
                        <th>Date de demande</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pendingLoans as $loan)
                        <tr>
                            <td>{{ $loan->id }}</td>

                            <td>
                                {{ $loan->book->title ?? 'Livre supprimé' }}
                            </td>

                            <td>
                                {{ $loan->member->first_name ?? '' }}
                                {{ $loan->member->last_name ?? '' }}
                            </td>

                            <td>
                                {{ $loan->loan_date->format('d/m/Y') }}
                            </td>

                            <td>
                                <span class="status pending">
                                    <i data-lucide="clock"></i>
                                    En attente
                                </span>
                            </td>

                            <td>
                                <div class="actions">

                                    <form
                                        action="{{ route('loans.accept', $loan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Accepter cette demande ?');"
                                    >
                                        @csrf

                                        <button type="submit" class="btn approve">
                                            <i data-lucide="check"></i>
                                            Accepter
                                        </button>
                                    </form>

                                    <form
                                        action="{{ route('loans.reject', $loan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Refuser cette demande ?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn reject">
                                            <i data-lucide="x"></i>
                                            Refuser
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                <i data-lucide="inbox"></i>
                                Aucune demande d'emprunt en attente.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- RECHERCHE ET FILTRES -->
    <form action="{{ route('loans.index') }}" method="GET" class="filters">

        <input
            type="text"
            name="search"
            placeholder="Rechercher un livre ou un adhérent..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">Tous les statuts</option>

            <option value="borrowed"
                {{ request('status') === 'borrowed' ? 'selected' : '' }}>
                En cours
            </option>

            <option value="returned"
                {{ request('status') === 'returned' ? 'selected' : '' }}>
                Retournés
            </option>

            <option value="late"
                {{ request('status') === 'late' ? 'selected' : '' }}>
                En retard
            </option>
        </select>

        <button type="submit" class="btn">
            <i data-lucide="search"></i>
            Rechercher
        </button>

        <a href="{{ route('loans.index') }}" class="btn reset">
            <i data-lucide="rotate-ccw"></i>
            Réinitialiser
        </a>
    </form>

    <!-- TABLEAU DES EMPRUNTS -->
    <section class="table-card">

        <div class="section-header">
            <div class="section-icon">
                <i data-lucide="book-open"></i>
            </div>
            <h2>Liste des emprunts</h2>
        </div>

        <p class="result-count">
            {{ $loans->count() }} emprunt(s) trouvé(s).
        </p>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Livre</th>
                        <th>Adhérent</th>
                        <th>Date d'emprunt</th>
                        <th>Retour prévu</th>
                        <th>Retour réel</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td>{{ $loan->id }}</td>

                            <td>
                                {{ $loan->book->title ?? 'Livre supprimé' }}
                            </td>

                            <td>
                                {{ $loan->member->first_name ?? '' }}
                                {{ $loan->member->last_name ?? '' }}
                            </td>

                            <td>
                                {{ $loan->loan_date->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $loan->due_date->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $loan->return_date
                                    ? $loan->return_date->format('d/m/Y')
                                    : 'Non retourné' }}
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
                                    <span class="status borrowed">
                                        <i data-lucide="book-open"></i>
                                        En cours
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">

                                    <a
                                        href="{{ route('loans.edit', $loan) }}"
                                        class="btn edit"
                                    >
                                        <i data-lucide="pencil"></i>
                                        Modifier
                                    </a>

                                    <form
                                        action="{{ route('loans.destroy', $loan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Supprimer cet emprunt ?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn delete">
                                            <i data-lucide="trash-2"></i>
                                            Supprimer
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">
                                <i data-lucide="inbox"></i>
                                Aucun emprunt ne correspond à votre recherche.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<script>
    const themeToggle = document.getElementById('theme-toggle');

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
