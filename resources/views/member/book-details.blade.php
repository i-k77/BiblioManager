
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} | BiblioManager</title>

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
            --cover-bg: #F7F3FA;
            --category-bg: #EDE3F7;
            --category-text: #54218A;
            --success-bg: #E1F3E9;
            --success-text: #247747;
            --danger-bg: #FCE8EC;
            --danger-text: #A52A45;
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
            --cover-bg: #2A2437;
            --category-bg: #382B49;
            --category-text: #D6B8F3;
            --success-bg: #193729;
            --success-text: #9BE0B4;
            --danger-bg: #47232D;
            --danger-text: #FFB5C2;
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
            gap: 12px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            color: #D6B8F3;
        }

        header h1 {
            margin: 0;
            font-size: 25px;
        }

        header p {
            margin: 6px 0 0;
            color: #C8B9D9;
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .header-actions a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            background: #38264F;
            border: 1px solid #60477C;
            padding: 11px 15px;
            border-radius: 8px;
            transition: .2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .header-actions a:hover {
            background: #59317E;
        }

        .theme-button {
            border: 1px solid #60477C;
            background: #38264F;
            color: white;
            padding: 11px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: .2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .theme-button:hover {
            background: #59317E;
        }

        .icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            vertical-align: middle;
        }

        main {
            max-width: 1100px;
            margin: 38px auto;
            padding: 0 22px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 25px;
            transition: .2s;
        }

        .back:hover {
            color: var(--primary-hover);
            transform: translateX(-3px);
        }

        .success-message, .error-message {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid var(--border);
        }

        .success-message {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .error-message {
            background: var(--danger-bg);
            color: var(--danger-text);
            display: block;
        }

        .details {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 40px;
            background: var(--surface);
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 20px var(--shadow);
            border: 1px solid var(--border);
            border-top: 4px solid var(--primary);
        }

        .cover {
            width: 100%;
            height: 450px;
            object-fit: contain;
            background: var(--cover-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px;
        }

        .placeholder {
            height: 450px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--cover-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--primary);
        }

        .placeholder .icon {
            width: 90px;
            height: 90px;
        }

        h2 {
            color: var(--heading);
            font-size: 30px;
            margin: 18px 0;
            line-height: 1.3;
        }

        .category {
            display: inline-block;
            background: var(--category-bg);
            color: var(--category-text);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .info {
            line-height: 1.8;
            margin-top: 25px;
        }

        .info p {
            margin: 13px 0;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }

        .info strong, .description strong {
            color: var(--heading);
        }

        .description {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            line-height: 1.8;
        }

        .description p {
            color: var(--muted);
            white-space: pre-line;
        }

        .available, .unavailable {
            padding: 12px 15px;
            border-radius: 9px;
            font-weight: bold;
            margin-top: 25px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .available {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .unavailable {
            background: var(--danger-bg);
            color: var(--danger-text);
        }

        .request-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-top: 15px;
            padding: 14px 22px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .request-button:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        .request-button:disabled {
            background: var(--muted);
            cursor: not-allowed;
            transform: none;
        }

        footer {
            text-align: center;
            color: var(--muted);
            padding: 25px;
            margin-top: 40px;
            font-size: 13px;
        }

        @media (max-width: 750px) {
            .details {
                grid-template-columns: 1fr;
                padding: 22px;
                gap: 25px;
            }

            .cover, .placeholder {
                height: 350px;
            }

            h2 { font-size: 25px; }

            header { padding: 20px; }

            .header-actions { flex-wrap: wrap; }
        }

        @media (max-width: 450px) {
            main { padding: 0 14px; }

            .details { padding: 16px; }

            .header-actions { width: 100%; }
        }
    </style>
</head>

<body>

<header>
    <div class="header-brand">
        <i data-lucide="book-open" class="brand-icon"></i>
        <div>
            <h1>BiblioManager</h1>
            <p>Fiche détaillée du livre</p>
        </div>
    </div>

    <div class="header-actions">
        <button type="button" class="theme-button" id="themeToggle">
            <i data-lucide="moon" class="icon"></i>
            <span>Mode sombre</span>
        </button>

        <a href="{{ route('member.dashboard') }}">
            <i data-lucide="arrow-left" class="icon"></i>
            Mon espace
        </a>
    </div>
</header>

<main>

    <a href="{{ route('member.catalog') }}" class="back">
        <i data-lucide="arrow-left" class="icon"></i>
        Retour au catalogue
    </a>

    @if(session('success'))
        <div class="success-message">
            <i data-lucide="check-circle" class="icon"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="details">

        <div>
            @if($book->cover)
                <img
                    src="{{ asset('storage/' . $book->cover) }}"
                    alt="Couverture de {{ $book->title }}"
                    class="cover"
                >
            @else
                <div class="placeholder">
                    <i data-lucide="book-open" class="icon"></i>
                </div>
            @endif
        </div>

        <div>
            <span class="category">
                {{ $book->category->name ?? 'Non classé' }}
            </span>

            <h2>{{ $book->title }}</h2>

            <div class="info">
                <p>
                    <strong>Auteur :</strong>
                    {{ $book->author }}
                </p>

                <p>
                    <strong>ISBN :</strong>
                    {{ $book->isbn }}
                </p>

                <p>
                    <strong>Année de publication :</strong>
                    {{ $book->publication_year ?: 'Non renseignée' }}
                </p>

                <p>
                    <strong>Catégorie :</strong>
                    {{ $book->category->name ?? 'Non classé' }}
                </p>
            </div>

            <div class="description">
                <strong>Description :</strong>
                <p>{{ $book->description ?: 'Aucune description disponible.' }}</p>
            </div>

            @if($book->quantity > 0)
                <p class="available">
                    <i data-lucide="check-circle" class="icon"></i>
                    {{ $book->quantity }} exemplaire(s) disponible(s)
                </p>

                <form method="POST" action="{{ route('member.loans.store') }}">
                    @csrf

                    <input
                        type="hidden"
                        name="book_id"
                        value="{{ $book->id }}"
                    >

                    <button type="submit" class="request-button">
                        <i data-lucide="book-plus" class="icon"></i>
                        Demander un emprunt
                    </button>
                </form>
            @else
                <p class="unavailable">
                    <i data-lucide="alert-circle" class="icon"></i>
                    Aucun exemplaire disponible actuellement.
                </p>

                <button class="request-button" disabled>
                    <i data-lucide="ban" class="icon"></i>
                    Indisponible
                </button>
            @endif
        </div>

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
            ? '<i data-lucide="sun" class="icon"></i><span>Mode clair</span>'
            : '<i data-lucide="moon" class="icon"></i><span>Mode sombre</span>';

        lucide.createIcons();
    }

    themeButton.addEventListener('click', function () {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });

    applyTheme(savedTheme);
    lucide.createIcons();
</script>

</body>
</html>
