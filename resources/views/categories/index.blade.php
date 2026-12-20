
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des catégories - BiblioManager</title>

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
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --shadow: #32105F12;
            --success-bg: #E8F5EC;
            --success-text: #25633B;
            --danger: #D94A68;
            --danger-hover: #BC3453;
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
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --shadow: #00000035;
            --success-bg: #203B30;
            --success-text: #B7E5C5;
            --danger: #D94A68;
            --danger-hover: #E76580;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: background .3s, color .3s;
        }

        .container {
            max-width: 1150px;
            margin: 45px auto;
            padding: 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 28px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        h1 {
            color: var(--heading);
            margin: 0;
            font-size: 26px;
        }

        .subtitle {
            color: var(--muted);
            margin: 9px 0 0;
            font-size: 13px;
        }

        .actions-top {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn,
        .back-btn,
        .theme-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 16px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: background .2s;
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
        }

        .btn:hover {
            background: var(--primary-hover);
        }

        .back-btn,
        .theme-button {
            background: var(--surface);
            color: var(--heading);
            border: 1px solid var(--border);
        }

        .back-btn:hover,
        .theme-button:hover {
            background: var(--accent);
        }

        .theme-button {
            cursor: pointer;
        }

        .btn i,
        .back-btn i,
        .theme-button i,
        .edit-link i,
        .delete-btn i {
            width: 16px;
            height: 16px;
        }

        .table-box {
            background: var(--surface);
            padding: 25px;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 5px 20px var(--shadow);
            overflow-x: auto;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-heading h2 {
            margin: 0;
            color: var(--heading);
            font-size: 17px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 16px 15px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 13px;
        }

        th {
            background: var(--table-head);
            color: var(--heading);
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            color: var(--text);
        }

        tbody tr {
            transition: background .2s;
        }

        tbody tr:hover {
            background: var(--soft);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .category-id {
            color: var(--muted);
            font-weight: 600;
        }

        .category-name {
            color: var(--heading);
            font-weight: 700;
        }

        .description {
            color: var(--muted);
            line-height: 1.5;
            max-width: 350px;
        }

        .actions-cell {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .edit-link,
        .delete-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 11px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .edit-link {
            color: var(--primary);
            background: var(--accent);
            border: 1px solid transparent;
        }

        .edit-link:hover {
            background: var(--primary);
            color: white;
        }

        .delete-btn {
            background: #FCE9ED;
            color: #BC3453;
            border: 1px solid transparent;
        }

        .delete-btn:hover {
            background: var(--danger);
            color: white;
        }

        [data-theme="dark"] .delete-btn {
            background: #492532;
            color: #F5A9BC;
        }

        [data-theme="dark"] .delete-btn:hover {
            background: var(--danger);
            color: white;
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 45px 20px;
        }

        .empty i {
            display: block;
            width: 35px;
            height: 35px;
            margin: 0 auto 12px;
            color: var(--primary);
        }

        .success {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--success-text);
            background: var(--success-bg);
            border: 1px solid var(--border);
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .success i {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        @media (max-width: 700px) {
            .container {
                margin: 20px auto;
                padding: 15px;
            }

            .header {
                align-items: flex-start;
            }

            .header-left {
                gap: 13px;
            }

            h1 {
                font-size: 21px;
            }

            .actions-top {
                width: 100%;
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
            {{ session('success') }}
        </div>
    @endif

    <div class="header">

        <div>
            <div class="header-left">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i data-lucide="arrow-left"></i>
                    Tableau de bord
                </a>

                <h1>Gestion des catégories</h1>
            </div>

            <p class="subtitle">
                Consultez et gérez les catégories de votre bibliothèque.
            </p>
        </div>

        <div class="actions-top">
            <button type="button" class="theme-button" id="theme-toggle">
                <i data-lucide="moon" id="theme-icon"></i>
                <span id="theme-text">Mode sombre</span>
            </button>

            <a href="{{ route('categories.create') }}" class="btn">
                <i data-lucide="plus"></i>
                Ajouter une catégorie
            </a>
        </div>

    </div>

    <div class="table-box">

        <div class="table-heading">
            <h2>Liste des catégories</h2>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr>
                        <td class="category-id">
                            #{{ $category->id }}
                        </td>

                        <td class="category-name">
                            {{ $category->name }}
                        </td>

                        <td class="description">
                            {{ $category->description ?? 'Aucune description' }}
                        </td>

                        <td>
                            <div class="actions-cell">

                                <a href="{{ route('categories.edit', $category) }}"
                                   class="edit-link">
                                    <i data-lucide="pencil"></i>
                                    Modifier
                                </a>

                                <form action="{{ route('categories.destroy', $category) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">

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
                        <td colspan="4" class="empty">
                            <i data-lucide="folder-open"></i>
                            Aucune catégorie enregistrée pour le moment.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

<script>
    const themeButton = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');
    const themeText = document.getElementById('theme-text');

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('bibliomanager-theme', theme);

        if (theme === 'dark') {
            themeIcon.setAttribute('data-lucide', 'sun');
            themeText.textContent = 'Mode clair';
        } else {
            themeIcon.setAttribute('data-lucide', 'moon');
            themeText.textContent = 'Mode sombre';
        }

        lucide.createIcons();
    }

    applyTheme(
        localStorage.getItem('bibliomanager-theme') || 'light'
    );

    themeButton.addEventListener('click', function () {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });

    lucide.createIcons();
</script>

</body>
</html>
