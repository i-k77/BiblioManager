
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue | BiblioManager</title>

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
            --error-bg: #FCE8EC;
            --error-text: #A52A45;
            --available: #247747;
            --empty-text: #81778D;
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
            --error-bg: #47232D;
            --error-text: #FFB5C2;
            --available: #9BE0B4;
            --empty-text: #B5A9C2;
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
            gap: 12px;
            flex-wrap: wrap;
        }

        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link, .theme-button {
            background: #38264F;
            border: 1px solid #60477C;
            padding: 11px 15px;
            border-radius: 9px;
            transition: .2s;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .back-link:hover, .theme-button:hover {
            background: #59317E;
            transform: translateY(-1px);
        }

        .theme-button {
            color: white;
            cursor: pointer;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        main {
            max-width: 1200px;
            margin: 38px auto;
            padding: 0 22px;
        }

        .welcome { margin-bottom: 25px; }

        .welcome h2 {
            color: var(--heading);
            font-size: 28px;
            margin: 0 0 9px;
        }

        .welcome p {
            color: var(--muted);
            line-height: 1.6;
            margin: 0;
        }

        .search-card {
            background: var(--surface);
            padding: 25px;
            border-radius: 15px;
            margin: 25px 0 30px;
            box-shadow: 0 5px 18px var(--shadow);
            border: 1px solid var(--border);
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 15px;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 14px;
            background: var(--surface);
            color: var(--text);
            outline: none;
        }

        input:focus, select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px #54218A20;
        }

        input::placeholder { color: var(--muted); }

        button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            transition: .2s;
        }

        button:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .icon {
            width: 17px;
            height: 17px;
            vertical-align: middle;
            flex-shrink: 0;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .book-card {
            background: var(--surface);
            padding: 22px;
            border-radius: 15px;
            box-shadow: 0 5px 18px var(--shadow);
            border: 1px solid var(--border);
            border-top: 4px solid var(--primary);
            display: flex;
            flex-direction: column;
            transition: .2s;
        }

        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 9px 23px var(--shadow);
        }

        .book-cover {
            width: 100%;
            height: 240px;
            object-fit: contain;
            background: var(--cover-bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .book-cover-placeholder {
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--cover-bg);
            border-radius: 10px;
            margin-bottom: 18px;
            color: var(--primary);
        }

        .book-cover-placeholder .icon {
            width: 55px;
            height: 55px;
        }

        .book-card h3 {
            color: var(--heading);
            margin: 0 0 12px;
            font-size: 19px;
            line-height: 1.4;
        }

        .book-card p {
            color: var(--muted);
            line-height: 1.6;
            font-size: 14px;
        }

        .book-card p strong { color: var(--text); }

        .category {
            display: inline-block;
            background: var(--category-bg);
            color: var(--category-text);
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .available {
            color: var(--available) !important;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .request-button {
            width: 100%;
            margin-top: 12px;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
        }

        .details-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-align: center;
            margin-top: 5px;
            padding: 12px;
            background: var(--category-bg);
            color: var(--category-text);
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            transition: .2s;
        }

        .details-link:hover { opacity: .8; }

        .success-message, .error-message {
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            border: 1px solid var(--border);
        }

        .success-message {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .error-message {
            background: var(--error-bg);
            color: var(--error-text);
        }

        .empty {
            background: var(--surface);
            padding: 35px;
            border-radius: 15px;
            text-align: center;
            color: var(--empty-text);
            grid-column: 1 / -1;
            border: 1px solid var(--border);
        }

        .empty h3 { color: var(--heading); }

        .empty .icon {
            width: 42px;
            height: 42px;
            color: var(--primary);
        }

        .pagination {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            width: 100%;
        }

        .pagination nav > div:first-child {
            display: none !important;
        }

        .pagination nav > div:last-child {
            display: flex !important;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .pagination nav > div:last-child > div:first-child {
            color: var(--muted);
            font-size: 13px;
            text-align: center;
        }

        .pagination nav > div:last-child > div:last-child {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .pagination nav span, .pagination nav a {
            color: var(--text);
            text-decoration: none;
        }

        .pagination nav a:hover { background: var(--category-bg); }

        .pagination svg {
            width: 18px !important;
            height: 18px !important;
            max-width: 18px !important;
            max-height: 18px !important;
            display: inline-block;
            vertical-align: middle;
        }

        .pagination button { padding: 8px 12px; }

        footer {
            text-align: center;
            color: var(--muted);
            padding: 25px;
            font-size: 13px;
        }

        @media (max-width: 800px) {
            .books-grid { grid-template-columns: repeat(2, 1fr); }
            .filters { grid-template-columns: 1fr; }
        }

        @media (max-width: 550px) {
            header {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .header-actions { width: 100%; }

            .books-grid { grid-template-columns: 1fr; }

            .book-card { padding: 18px; }

            main { padding: 0 14px; }

            .header-brand { flex-wrap: wrap; }

            .header-logo { width: 125px; }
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
            <i data-lucide="moon" class="icon"></i>
            <span>Mode sombre</span>
        </button>

        <a href="{{ route('member.dashboard') }}" class="back-link">
            <i data-lucide="arrow-left" class="icon"></i>
            Mon espace
        </a>
    </div>
</header>

<main>

    <section class="welcome">
        <h2>Découvrir nos livres</h2>
        <p>Recherchez vos prochains livres parmi les ouvrages disponibles.</p>
    </section>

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

    <section class="search-card">
        <form method="GET" action="{{ route('member.catalog') }}">
            <div class="filters">

                <input
                    type="text"
                    name="search"
                    placeholder="Rechercher par titre ou auteur..."
                    value="{{ request('search') }}"
                >

                <select name="category_id">
                    <option value="">Toutes les catégories</option>

                    @foreach($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">
                    <i data-lucide="search" class="icon"></i>
                    Rechercher
                </button>

            </div>
        </form>
    </section>

    <section>
        <div class="books-grid">

            @forelse($books as $book)

                <article class="book-card">

                    @if($book->cover)
                        <img
                            src="{{ asset('storage/' . $book->cover) }}"
                            alt="Couverture de {{ $book->title }}"
                            class="book-cover"
                        >
                    @else
                        <div class="book-cover-placeholder">
                            <i data-lucide="book-open" class="icon"></i>
                        </div>
                    @endif

                    <h3>{{ $book->title }}</h3>

                    <a href="{{ route('member.books.show', $book->id) }}"
                       class="details-link">
                        <i data-lucide="eye" class="icon"></i>
                        Voir les détails
                    </a>

                    <p>
                        <strong>Auteur :</strong>
                        {{ $book->author }}
                    </p>

                    <p>
                        <strong>ISBN :</strong>
                        {{ $book->isbn }}
                    </p>

                    <p>
                        <strong>Année :</strong>
                        {{ $book->publication_year ?: 'Non renseignée' }}
                    </p>

                    <p>
                        <strong>Catégorie :</strong><br><br>
                        <span class="category">
                            {{ $book->category->name ?? 'Non classé' }}
                        </span>
                    </p>

                    @if($book->description)
                        <p>{{ $book->description }}</p>
                    @endif

                    <p class="available">
                        <i data-lucide="check-circle" class="icon"></i>
                        {{ $book->quantity }} exemplaire(s) disponible(s)
                    </p>

                    <form method="POST" action="{{ route('member.favorites.store') }}">
                        @csrf

                        <input
                            type="hidden"
                            name="book_id"
                            value="{{ $book->id }}"
                        >

                        <button type="submit" class="request-button">
                            <i data-lucide="heart" class="icon"></i>
                            Ajouter aux favoris
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route('member.loans.store') }}"
                    >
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

                </article>

            @empty

                <div class="empty">
                    <i data-lucide="book-x" class="icon"></i>
                    <h3>Aucun livre trouvé</h3>
                    <p>Essayez une autre recherche ou une autre catégorie.</p>
                </div>

            @endforelse

        </div>

        <div class="pagination">
            {{ $books->links() }}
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
