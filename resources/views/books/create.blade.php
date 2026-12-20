
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un livre | BiblioManager</title>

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
            min-height: 100vh;
            padding: 35px 18px;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: background 0.3s, color 0.3s;
        }

        .container {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
            padding: 35px 40px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 8px 30px var(--shadow);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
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
            font-size: 13px;
            font-weight: bold;
            transition: background 0.2s;
        }

        .theme-button:hover {
            background: var(--accent);
        }

        .page-heading {
            margin-bottom: 28px;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--border);
        }

        .page-heading h1 {
            margin: 0 0 9px;
            color: var(--heading);
            font-size: 27px;
        }

        .page-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .error {
            display: flex;
            gap: 12px;
            padding: 15px 18px;
            margin-bottom: 24px;
            background: #FEE2E2;
            color: #991B1B;
            border-radius: 10px;
            font-size: 14px;
        }

        .error i {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .error ul {
            margin: 0;
            padding-left: 18px;
        }

        [data-theme="dark"] .error {
            background: #49252F;
            color: #FECACA;
        }

        .warning {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 20px;
            background: var(--soft);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 12px;
            line-height: 1.7;
            font-size: 14px;
        }

        .warning i {
            width: 22px;
            height: 22px;
            color: var(--primary);
            flex-shrink: 0;
        }

        .warning a {
            color: var(--primary);
            font-weight: bold;
            text-decoration: none;
        }

        .warning a:hover {
            text-decoration: underline;
        }

        .form-section {
            margin-bottom: 25px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 18px;
            color: var(--heading);
            font-size: 16px;
            font-weight: bold;
        }

        .section-title i {
            width: 19px;
            height: 19px;
            color: var(--primary);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 20px;
        }

        .field {
            margin-bottom: 17px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text);
            font-size: 13px;
            font-weight: bold;
        }

        .required {
            color: #C2415D;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--input);
            color: var(--text);
            font-family: inherit;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--accent);
        }

        input::placeholder,
        textarea::placeholder {
            color: var(--muted);
            opacity: 0.8;
        }

        textarea {
            min-height: 115px;
            resize: vertical;
            line-height: 1.6;
        }

        select {
            cursor: pointer;
        }

        input[type="file"] {
            padding: 9px;
        }

        input[type="file"]::file-selector-button {
            padding: 9px 13px;
            margin-right: 12px;
            background: var(--accent);
            color: var(--heading);
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .help {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        #cover-preview {
            display: none;
            width: 125px;
            height: 165px;
            object-fit: cover;
            margin-top: 14px;
            border-radius: 9px;
            border: 1px solid var(--border);
            box-shadow: 0 3px 12px var(--shadow);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 22px;
            margin-top: 10px;
            border-top: 1px solid var(--border);
        }

        .cancel-button,
        .submit-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        .cancel-button {
            background: var(--soft);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .cancel-button:hover {
            background: var(--accent);
        }

        .submit-button {
            background: var(--primary);
            color: white;
            border: none;
        }

        .submit-button:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .cancel-button i,
        .submit-button i {
            width: 17px;
            height: 17px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px 10px;
            }

            .container {
                padding: 23px 18px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .cancel-button,
            .submit-button {
                width: 100%;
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
            <span id="theme-label">Mode sombre</span>
        </button>
    </div>

    <div class="page-heading">
        <h1>Ajouter un livre</h1>
        <p>Remplissez les informations ci-dessous pour ajouter un nouveau livre à votre bibliothèque.</p>
    </div>

    @if ($errors->any())
        <div class="error">
            <i data-lucide="alert-circle"></i>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($categories->isEmpty())

        <div class="warning">
            <i data-lucide="info"></i>
            <div>
                <strong>Aucune catégorie disponible.</strong><br>
                Vous devez d'abord créer une catégorie avant de pouvoir ajouter un livre.
                <br>
                <a href="{{ route('categories.create') }}">Créer une catégorie</a>
            </div>
        </div>

    @else

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-section">
                <h2 class="section-title">
                    <i data-lucide="book-open"></i>
                    Informations du livre
                </h2>

                <div class="form-grid">

                    <div class="field full">
                        <label for="title">Titre du livre <span class="required">*</span></label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Ex : Le Petit Prince"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="author">Auteur <span class="required">*</span></label>
                        <input
                            type="text"
                            id="author"
                            name="author"
                            value="{{ old('author') }}"
                            placeholder="Nom de l'auteur"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="isbn">ISBN <span class="required">*</span></label>
                        <input
                            type="text"
                            id="isbn"
                            name="isbn"
                            value="{{ old('isbn') }}"
                            placeholder="Numéro ISBN"
                            required
                        >
                    </div>

                    <div class="field full">
                        <label for="description">Description</label>
                        <textarea
                            id="description"
                            name="description"
                            placeholder="Présentez brièvement le contenu du livre..."
                        >{{ old('description') }}</textarea>
                    </div>

                </div>
            </div>

            <div class="form-section">
                <h2 class="section-title">
                    <i data-lucide="image"></i>
                    Couverture du livre
                </h2>

                <div class="field">
                    <label for="cover">Choisir une couverture</label>
                    <input
                        type="file"
                        name="cover"
                        id="cover"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <p class="help">
                        Formats acceptés : JPG, JPEG, PNG et WEBP.
                        Taille maximale : 2 Mo.
                    </p>

                    <img id="cover-preview" alt="Aperçu de la couverture sélectionnée">
                </div>
            </div>

            <div class="form-section">
                <h2 class="section-title">
                    <i data-lucide="library"></i>
                    Classement et disponibilité
                </h2>

                <div class="form-grid">

                    <div class="field">
                        <label for="publication_year">Année de publication</label>
                        <input
                            type="number"
                            id="publication_year"
                            name="publication_year"
                            value="{{ old('publication_year') }}"
                            placeholder="Ex : 2024"
                        >
                    </div>

                    <div class="field">
                        <label for="quantity">Quantité <span class="required">*</span></label>
                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            min="0"
                            value="{{ old('quantity', 1) }}"
                            required
                        >
                    </div>

                    <div class="field full">
                        <label for="category_id">Catégorie <span class="required">*</span></label>
                        <select name="category_id" id="category_id" required>
                            <option value="">-- Choisir une catégorie --</option>

                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('books.index') }}" class="cancel-button">
                    Annuler
                </a>

                <button type="submit" class="submit-button">
                    <i data-lucide="save"></i>
                    Enregistrer le livre
                </button>
            </div>

        </form>

    @endif

</div>

<script>
    const themeButton = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');
    const themeLabel = document.getElementById('theme-label');

    function refreshIcons() {
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('bibliomanager-theme', theme);

        if (themeIcon && themeLabel) {
            themeIcon.setAttribute(
                'data-lucide',
                theme === 'dark' ? 'sun' : 'moon'
            );

            themeLabel.textContent =
                theme === 'dark' ? 'Mode clair' : 'Mode sombre';

            refreshIcons();
        }
    }

    applyTheme(
        localStorage.getItem('bibliomanager-theme') || 'light'
    );

    if (themeButton) {
        themeButton.addEventListener('click', function () {
            const currentTheme =
                document.documentElement.getAttribute('data-theme');

            applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
        });
    }

    const coverInput = document.getElementById('cover');
    const preview = document.getElementById('cover-preview');

    let previewUrl = null;

    if (coverInput && preview) {
        coverInput.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (file) {
                previewUrl = URL.createObjectURL(file);
                preview.src = previewUrl;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
                preview.removeAttribute('src');
            }
        });
    }

    refreshIcons();
</script>

</body>
</html>
