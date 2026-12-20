
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un livre - BiblioManager</title>

    <script>
        const savedTheme = localStorage.getItem('bibliomanager-theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --background: #F5F3F8;
            --surface: #FFFFFF;
            --text: #342B40;
            --heading: #32105F;
            --muted: #81778D;
            --border: #E9E2F0;
            --soft: #F7F3FA;
            --input: #FFFFFF;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --shadow: #32105F12;
        }

        [data-theme="dark"] {
            --background: #11101A;
            --surface: #201B2B;
            --text: #EAE4F1;
            --heading: #E8D7FA;
            --muted: #B5A9C2;
            --border: #393047;
            --soft: #2A2437;
            --input: #2A2437;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --shadow: #00000035;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 18px;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: background .3s, color .3s;
        }

        .container {
            max-width: 780px;
            margin: 15px auto;
            padding: 38px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 8px 30px var(--shadow);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        .back:hover {
            color: var(--primary-hover);
        }

        .back i,
        .theme-button i {
            width: 17px;
            height: 17px;
        }

        .theme-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 14px;
            background: var(--soft);
            color: var(--heading);
            border: 1px solid var(--border);
            border-radius: 9px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
        }

        .theme-button:hover {
            background: var(--accent);
        }

        h1 {
            margin: 0 0 9px;
            color: var(--heading);
            font-size: 28px;
        }

        .subtitle {
            margin: 0 0 28px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            color: var(--text);
            font-size: 14px;
            font-weight: 600;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--input);
            color: var(--text);
            font-family: inherit;
            font-size: 14px;
            transition: border .2s, box-shadow .2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--accent);
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        input[type="file"] {
            padding: 10px;
        }

        input[type="file"]::file-selector-button {
            padding: 9px 13px;
            margin-right: 12px;
            background: var(--accent);
            color: var(--heading);
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: 600;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
            color: var(--heading);
            font-size: 15px;
            font-weight: 700;
        }

        .section-title i {
            width: 19px;
            height: 19px;
            color: var(--primary);
        }

        .cover-preview {
            display: block;
            width: 150px;
            height: 200px;
            object-fit: cover;
            margin-top: 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--soft);
        }

        .help {
            color: var(--muted);
            font-size: 12px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .no-cover {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 13px;
            padding: 14px;
            background: var(--soft);
            border-radius: 9px;
        }

        .no-cover i {
            width: 18px;
            height: 18px;
        }

        .error {
            padding: 14px 18px;
            margin-bottom: 22px;
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
            border-radius: 9px;
            font-size: 13px;
        }

        .error ul {
            margin: 0;
            padding-left: 20px;
            line-height: 1.8;
        }

        [data-theme="dark"] .error {
            background: #49252F;
            color: #FECACA;
            border-color: #713744;
        }

        .submit-button {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            width: 100%;
            margin-top: 32px;
            padding: 14px 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .submit-button:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .submit-button i {
            width: 18px;
            height: 18px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px 10px;
            }

            .container {
                margin: 5px auto;
                padding: 23px 18px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <a href="{{ route('books.index') }}" class="back">
            <i data-lucide="arrow-left"></i>
            Retour aux livres
        </a>

        <button type="button" class="theme-button" id="theme-toggle">
            <i data-lucide="moon" id="theme-icon"></i>
            <span id="theme-text">Mode sombre</span>
        </button>
    </div>

    <h1>Modifier un livre</h1>
    <p class="subtitle">
        Modifiez les informations du livre et enregistrez vos changements.
    </p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="section-title">
            <i data-lucide="book-open"></i>
            Informations du livre
        </div>

        <label for="title">Titre du livre</label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $book->title) }}"
            required
        >

        <label for="author">Auteur</label>
        <input
            type="text"
            id="author"
            name="author"
            value="{{ old('author', $book->author) }}"
            required
        >

        <label for="isbn">ISBN</label>
        <input
            type="text"
            id="isbn"
            name="isbn"
            value="{{ old('isbn', $book->isbn) }}"
            required
        >

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            rows="4"
        >{{ old('description', $book->description) }}</textarea>

        <div class="section-title">
            <i data-lucide="image"></i>
            Couverture du livre
        </div>

        <label>Couverture actuelle</label>

        @if ($book->cover)
            <img
                src="{{ asset('storage/' . $book->cover) }}"
                alt="Couverture actuelle"
                class="cover-preview"
                id="cover-preview"
            >
        @else
            <p class="no-cover">
                <i data-lucide="image-off"></i>
                Aucune couverture enregistrée.
            </p>

            <img
                id="cover-preview"
                class="cover-preview"
                style="display:none;"
                alt="Nouvelle couverture"
            >
        @endif

        <label for="cover">Choisir une nouvelle couverture</label>
        <input
            type="file"
            name="cover"
            id="cover"
            accept="image/jpeg,image/png,image/webp"
        >

        <p class="help">
            Formats acceptés : JPG, JPEG, PNG et WEBP.
            Taille maximale : 2 Mo.
            Laissez vide pour conserver la couverture actuelle.
        </p>

        <div class="section-title">
            <i data-lucide="library"></i>
            Classement et disponibilité
        </div>

        <label for="publication_year">Année de publication</label>
        <input
            type="number"
            id="publication_year"
            name="publication_year"
            value="{{ old('publication_year', $book->publication_year) }}"
        >

        <label for="quantity">Quantité</label>
        <input
            type="number"
            id="quantity"
            name="quantity"
            min="0"
            value="{{ old('quantity', $book->quantity) }}"
            required
        >

        <label for="category_id">Catégorie</label>
        <select name="category_id" id="category_id" required>
            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="submit-button">
            <i data-lucide="save"></i>
            Enregistrer les modifications
        </button>
    </form>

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

    const coverInput = document.getElementById('cover');

    if (coverInput) {
        coverInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('cover-preview');

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        });
    }

    lucide.createIcons();
</script>

</body>
</html>
