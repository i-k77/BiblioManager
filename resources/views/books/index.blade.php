
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des livres | BiblioManager</title>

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
            --shadow: #32105F12;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --success-bg: #DCFCE7;
            --success-text: #166534;
            --danger: #B42332;
            --danger-hover: #941D2A;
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
            --success-bg: #183C30;
            --success-text: #86EFAC;
            --danger: #D94B5B;
            --danger-hover: #B83D4B;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            transition: background .2s, color .2s;
        }

        .container {
            max-width: 1450px;
            margin: 0 auto;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .header-left h1 {
            color: var(--heading);
            font-size: 27px;
            margin-bottom: 8px;
        }

        .header-left p {
            color: var(--muted);
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--primary);
            color: white;
            padding: 12px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn i {
            width: 18px;
            height: 18px;
        }

        .back-btn,
        .theme-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 15px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .back-btn {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
            text-decoration: none;
        }

        .back-btn:hover,
        .theme-button:hover {
            background: var(--accent);
        }

        .theme-button {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .back-btn i,
        .theme-button i {
            width: 17px;
            height: 17px;
        }

        .section-title {
            color: var(--heading);
            font-size: 19px;
            margin-bottom: 18px;
        }

        .table-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 23px;
            box-shadow: 0 4px 15px var(--shadow);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 15px 13px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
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

        tbody tr:hover {
            background: var(--soft);
        }

        .cover-thumb {
            width: 55px;
            height: 75px;
            object-fit: contain;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 7px;
        }

        .no-cover {
            width: 55px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--soft);
            border: 1px solid var(--border);
            border-radius: 7px;
            color: var(--muted);
        }

        .no-cover i {
            width: 25px;
            height: 25px;
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 35px;
        }

        .success {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--success-text);
            background: var(--success-bg);
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 22px;
            border: 1px solid var(--border);
            font-size: 14px;
        }

        .success i {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 13px;
            white-space: nowrap;
        }

        .edit-link,
        .delete-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .edit-link {
            color: var(--primary);
        }

        .edit-link:hover {
            text-decoration: underline;
        }

        .edit-link i,
        .delete-btn i {
            width: 15px;
            height: 15px;
        }

        .delete-btn {
            background: var(--danger);
            color: white;
            border: none;
            padding: 8px 11px;
            border-radius: 7px;
            cursor: pointer;
            transition: .2s;
        }

        .delete-btn:hover {
            background: var(--danger-hover);
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 12px;
            padding: 25px 10px 10px;
        }

        @media (max-width: 750px) {
            .container {
                padding: 20px 14px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions > * {
                flex: 1;
            }

            .header-left h1 {
                font-size: 23px;
            }

            .table-box {
                padding: 13px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    @if (session('success'))
        <div class="success">
            <i data-lucide="check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <header class="header">

        <div class="header-left">
            <h1>Gestion des livres</h1>
            <p>Consultez et gérez les livres de votre bibliothèque.</p>
        </div>

        <div class="header-actions">

            <a href="{{ route('dashboard') }}" class="back-btn">
                <i data-lucide="arrow-left"></i>
                Tableau de bord
            </a>

            <button type="button" class="theme-button" id="themeToggle">
                <i data-lucide="moon"></i>
                <span>Mode sombre</span>
            </button>

            <a href="{{ route('books.create') }}" class="btn">
                <i data-lucide="plus"></i>
                Ajouter un livre
            </a>

        </div>

    </header>

    <section class="table-box">

        <h2 class="section-title">Liste des livres</h2>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Couverture</th>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>ISBN</th>
                        <th>Catégorie</th>
                        <th>Année</th>
                        <th>Quantité</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($books as $book)

                        <tr>
                            <td>{{ $book->id }}</td>

                            <td>
                                @if($book->cover)
                                    <img
                                        src="{{ asset('storage/' . $book->cover) }}"
                                        alt="Couverture de {{ $book->title }}"
                                        class="cover-thumb"
                                    >
                                @else
                                    <div class="no-cover">
                                        <i data-lucide="book-open"></i>
                                    </div>
                                @endif
                            </td>

                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->isbn }}</td>
                            <td>{{ $book->category->name ?? 'Non classé' }}</td>
                            <td>{{ $book->publication_year ?? 'Non précisée' }}</td>
                            <td>{{ $book->quantity }}</td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('books.edit', $book) }}"
                                       class="edit-link">
                                        <i data-lucide="pencil"></i>
                                        Modifier
                                    </a>

                                    <form action="{{ route('books.destroy', $book) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer ce livre ?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            <i data-lucide="trash-2"></i>
                                            Supprimer
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty">
                                Aucun livre enregistré pour le moment.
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

</div>

<script>
    const themeButton = document.getElementById('themeToggle');

    function refreshIcons() {
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);

        localStorage.setItem('bibliomanager-theme', theme);

        themeButton.innerHTML = theme === 'dark'
            ? '<i data-lucide="sun"></i><span>Mode clair</span>'
            : '<i data-lucide="moon"></i><span>Mode sombre</span>';

        refreshIcons();
    }

    themeButton.addEventListener('click', function () {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });

    applyTheme(savedTheme);
    refreshIcons();
</script>

</body>
</html>
