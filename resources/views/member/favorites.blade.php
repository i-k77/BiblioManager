
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes favoris | BiblioManager</title>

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
            --shadow: #32105F12;
            --header: #17152B;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --success-bg: #DCFCE7;
            --success-text: #166534;
            --danger: #B42332;
        }

        [data-theme="dark"] {
            --background: #11101A;
            --surface: #201B2B;
            --text: #EAE4F1;
            --heading: #E8D7FA;
            --muted: #B5A9C2;
            --border: #393047;
            --soft: #2A2437;
            --shadow: #00000035;
            --header: #171325;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --success-bg: #183C30;
            --success-text: #86EFAC;
            --danger: #D94B5B;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: background 0.3s, color 0.3s;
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

        header a,
        .theme-button {
            color: white;
            text-decoration: none;
            font-weight: bold;
            background: #38264F;
            border: 1px solid #60477C;
            padding: 10px 14px;
            border-radius: 8px;
            transition: 0.2s;
        }

        header a:hover,
        .theme-button:hover {
            background: #59317E;
        }

        .theme-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        main {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 20px;
            min-height: 65vh;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--heading);
            margin-bottom: 8px;
        }

        .page-title i {
            width: 25px;
            height: 25px;
        }

        .intro {
            color: var(--muted);
            line-height: 1.6;
        }

        .success {
            background: var(--success-bg);
            color: var(--success-text);
            padding: 14px 18px;
            border-radius: 10px;
            margin: 20px 0;
            border: 1px solid var(--border);
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 25px;
        }

        .book-card {
            background: var(--surface);
            padding: 22px;
            border-radius: 15px;
            border: 1px solid var(--border);
            border-top: 4px solid var(--primary);
            box-shadow: 0 4px 15px var(--shadow);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px var(--shadow);
        }

        .cover,
        .placeholder {
            width: 100%;
            height: 230px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .cover {
            object-fit: contain;
            background: var(--soft);
            padding: 8px;
        }

        .placeholder {
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--soft);
            color: var(--primary);
        }

        .placeholder i {
            width: 65px;
            height: 65px;
            stroke-width: 1.5;
        }

        .book-card h3 {
            color: var(--heading);
            font-size: 19px;
            line-height: 1.4;
        }

        .book-card p {
            color: var(--muted);
            line-height: 1.6;
        }

        .category {
            display: inline-block;
            background: var(--accent);
            color: var(--primary);
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .details-link,
        .remove-button {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .details-link {
            background: var(--primary);
            color: white;
        }

        .details-link:hover {
            background: var(--primary-hover);
        }

        .remove-button {
            background: var(--danger);
            color: white;
            border: none;
            cursor: pointer;
        }

        .remove-button:hover {
            filter: brightness(0.85);
        }

        .empty {
            background: var(--surface);
            padding: 45px 25px;
            text-align: center;
            border-radius: 15px;
            color: var(--muted);
            margin-top: 25px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 15px var(--shadow);
        }

        .empty > i {
            width: 55px;
            height: 55px;
            color: var(--primary);
        }

        .empty h3 {
            color: var(--heading);
        }

        .empty a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
            padding: 12px 20px;
            background: var(--primary);
            color: white;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.2s;
        }

        .empty a:hover {
            background: var(--primary-hover);
        }

        footer {
            text-align: center;
            color: var(--muted);
            padding: 25px;
            margin-top: 30px;
        }

        @media (max-width: 800px) {
            .books-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-brand {
                flex-wrap: wrap;
            }

            .header-logo {
                width: 125px;
            }

            .header-actions {
                width: 100%;
            }

            .books-grid {
                grid-template-columns: 1fr;
            }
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

        <a href="{{ route('member.dashboard') }}">
            <i data-lucide="arrow-left"></i>
            Mon espace
        </a>
    </div>
</header>

<main>

    <h2 class="page-title">
        <i data-lucide="heart"></i>
        Ma liste de favoris
    </h2>

    <p class="intro">
        Retrouvez ici tous les livres que vous avez enregistrés.
    </p>

    @if(session('success'))
        <div class="success">
            <i data-lucide="check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($favorites->isEmpty())

        <div class="empty">
            <i data-lucide="bookmark"></i>

            <h3>Vous n'avez pas encore de favoris</h3>

            <p>
                Découvrez notre catalogue et ajoutez vos livres préférés.
            </p>

            <a href="{{ route('member.catalog') }}">
                <i data-lucide="book-open"></i>
                Découvrir le catalogue
            </a>
        </div>

    @else

        <div class="books-grid">

            @foreach($favorites as $favorite)

                @if($favorite->book)

                    <article class="book-card">

                        @if($favorite->book->cover)
                            <img
                                src="{{ asset('storage/' . $favorite->book->cover) }}"
                                alt="Couverture de {{ $favorite->book->title }}"
                                class="cover"
                            >
                        @else
                            <div class="placeholder">
                                <i data-lucide="book-open"></i>
                            </div>
                        @endif

                        <h3>{{ $favorite->book->title }}</h3>

                        <p>
                            <strong>Auteur :</strong>
                            {{ $favorite->book->author }}
                        </p>

                        <p>
                            <strong>Catégorie :</strong><br><br>

                            <span class="category">
                                {{ $favorite->book->category->name ?? 'Non classé' }}
                            </span>
                        </p>

                        <a
                            href="{{ route('member.books.show', $favorite->book->id) }}"
                            class="details-link"
                        >
                            <i data-lucide="eye"></i>
                            Voir les détails
                        </a>

                        <form
                            method="POST"
                            action="{{ route('member.favorites.destroy', $favorite->id) }}"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="remove-button">
                                <i data-lucide="heart-off"></i>
                                Retirer des favoris
                            </button>
                        </form>

                    </article>

                @endif

            @endforeach

        </div>

    @endif

</main>

<footer>
    © 2026 BiblioManager — Gestion intelligente de bibliothèque
</footer>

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
        const currentTheme = document.documentElement.getAttribute('data-theme');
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
