
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des adhérents - BiblioManager</title>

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
            --table-hover: #F7F3FA;
            --shadow: #32105F12;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --success-bg: #E3F5EB;
            --success-text: #23764B;
            --danger-bg: #FCE7EC;
            --danger-text: #BE3455;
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
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --success-bg: #183B30;
            --success-text: #8ED5AE;
            --danger-bg: #492532;
            --danger-text: #F2A5B8;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: background 0.3s, color 0.3s;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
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

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn,
        .back-btn,
        .theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 16px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            transition: 0.2s;
        }

        .btn {
            background: var(--primary);
            color: white;
            border: 1px solid var(--primary);
        }

        .btn:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-1px);
        }

        .back-btn {
            background: var(--surface);
            color: var(--heading);
            border: 1px solid var(--border);
        }

        .back-btn:hover {
            background: var(--accent);
        }

        .theme-toggle {
            background: var(--soft);
            color: var(--heading);
            border: 1px solid var(--border);
            cursor: pointer;
        }

        .theme-toggle:hover {
            background: var(--accent);
        }

        .btn i,
        .back-btn i,
        .theme-toggle i,
        .edit-link i,
        .delete-btn i,
        .empty-icon {
            width: 17px;
            height: 17px;
        }

        .table-box {
            background: var(--surface);
            padding: 25px;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 3px 12px var(--shadow);
            overflow-x: auto;
            transition: background 0.3s;
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .table-heading h2 {
            margin: 0;
            color: var(--heading);
            font-size: 17px;
        }

        .table-count {
            color: var(--muted);
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th,
        td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 13px;
        }

        th {
            background: var(--table-head);
            color: var(--heading);
            white-space: nowrap;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        td {
            color: var(--text);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover td {
            background: var(--table-hover);
        }

        .member-id {
            color: var(--muted);
            font-weight: bold;
        }

        .member-name {
            color: var(--heading);
            font-weight: bold;
        }

        .edit-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
            margin-right: 12px;
            white-space: nowrap;
        }

        .edit-link:hover {
            color: var(--primary-hover);
        }

        .delete-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid transparent;
            padding: 8px 11px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            font-size: 12px;
            white-space: nowrap;
            transition: 0.2s;
        }

        .delete-btn:hover {
            border-color: var(--danger-text);
            opacity: 0.85;
        }

        .success {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--success-text);
            background: var(--success-bg);
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 22px;
            border: 1px solid var(--success-text);
            font-size: 14px;
        }

        .success i {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 45px 20px;
        }

        .empty-icon {
            display: block;
            width: 32px;
            height: 32px;
            margin: 0 auto 12px;
            color: var(--muted);
        }

        .empty p {
            margin: 0;
        }

        @media (max-width: 700px) {
            .container {
                margin: 20px auto;
                padding: 15px;
            }

            .header,
            .header-left,
            .header-actions {
                width: 100%;
            }

            .header {
                align-items: stretch;
            }

            .header-left {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-actions {
                flex-direction: column;
            }

            .header-actions a,
            .theme-toggle {
                width: 100%;
            }

            h1 {
                font-size: 22px;
            }

            .table-box {
                padding: 15px;
            }

            .table-heading {
                align-items: flex-start;
                flex-direction: column;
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

    <div class="header">

        <div class="header-left">
            <a href="{{ route('dashboard') }}" class="back-btn">
                <i data-lucide="arrow-left"></i>
                Tableau de bord
            </a>

            <h1>Gestion des adhérents</h1>
        </div>

        <div class="header-actions">
            <button type="button" class="theme-toggle" id="themeToggle">
                <i data-lucide="moon"></i>
                <span id="themeLabel">Mode sombre</span>
            </button>

            <a href="{{ route('members.create') }}" class="btn">
                <i data-lucide="user-plus"></i>
                Ajouter un adhérent
            </a>
        </div>
    </div>

    <div class="table-box">

        <div class="table-heading">
            <h2>Liste des adhérents</h2>
            <span class="table-count">
                {{ $members->count() }} adhérent(s)
            </span>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Date d'inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($members as $member)
                    <tr>
                        <td class="member-id">{{ $member->id }}</td>
                        <td class="member-name">{{ $member->last_name }}</td>
                        <td>{{ $member->first_name }}</td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->phone ?? 'Non renseigné' }}</td>
                        <td>{{ $member->registration_date }}</td>

                        <td>
                            <a href="{{ route('members.edit', $member) }}"
                               class="edit-link">
                                <i data-lucide="pencil"></i>
                                Modifier
                            </a>

                            <form action="{{ route('members.destroy', $member) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer cet adhérent ?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn">
                                    <i data-lucide="trash-2"></i>
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            <i data-lucide="users" class="empty-icon"></i>
                            <p>Aucun adhérent enregistré pour le moment.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
    const themeToggle = document.getElementById('themeToggle');
    const themeLabel = document.getElementById('themeLabel');

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('bibliomanager-theme', theme);

        themeLabel.textContent = theme === 'dark'
            ? 'Mode clair'
            : 'Mode sombre';

        themeToggle.querySelector('i').setAttribute(
            'data-lucide',
            theme === 'dark' ? 'sun' : 'moon'
        );

        lucide.createIcons();
    }

    applyTheme(
        localStorage.getItem('bibliomanager-theme') || 'light'
    );

    themeToggle.addEventListener('click', function () {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });

    lucide.createIcons();
</script>

</body>
</html>
