
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une catégorie - BiblioManager</title>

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
            padding: 25px 15px;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: background 0.3s, color 0.3s;
        }

        .container {
            max-width: 650px;
            margin: 35px auto;
            padding: 35px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 5px 20px var(--shadow);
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
            font-weight: bold;
            font-size: 14px;
        }

        .back:hover {
            color: var(--primary-hover);
        }

        .back i,
        .theme-button i,
        .submit-button i {
            width: 18px;
            height: 18px;
        }

        .theme-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            background: var(--soft);
            color: var(--heading);
            border: 1px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            transition: background 0.2s;
        }

        .theme-button:hover {
            background: var(--accent);
        }

        h1 {
            margin: 0 0 10px;
            color: var(--heading);
            font-size: 27px;
        }

        .subtitle {
            margin: 0 0 28px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            font-size: 14px;
            color: var(--text);
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 14px;
            margin-bottom: 22px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--input);
            color: var(--text);
            font-family: inherit;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--accent);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input::placeholder,
        textarea::placeholder {
            color: var(--muted);
        }

        .submit-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--primary);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.2s, transform 0.2s;
        }

        .submit-button:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .error {
            padding: 13px 16px;
            margin-bottom: 24px;
            color: #991B1B;
            background: #FEE2E2;
            border: 1px solid #FECACA;
            border-radius: 9px;
            font-size: 14px;
        }

        .error p {
            margin: 5px 0;
        }

        [data-theme="dark"] .error {
            color: #FECACA;
            background: #49252F;
            border-color: #713744;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-top: 5px;
        }

        .cancel {
            color: var(--muted);
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .cancel:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .container {
                margin: 15px auto;
                padding: 22px;
            }

            h1 {
                font-size: 23px;
            }

            .top-bar {
                align-items: flex-start;
            }

            .theme-button {
                padding: 8px 10px;
            }

            .form-actions {
                align-items: stretch;
                flex-direction: column;
                gap: 15px;
            }

            .submit-button {
                width: 100%;
            }

            .cancel {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <a href="{{ route('categories.index') }}" class="back">
            <i data-lucide="arrow-left"></i>
            Retour aux catégories
        </a>

        <button type="button" class="theme-button" id="theme-toggle">
            <i data-lucide="moon"></i>
            <span id="theme-label">Mode sombre</span>
        </button>
    </div>

    <h1>Ajouter une catégorie</h1>
    <p class="subtitle">
        Remplissez les informations ci-dessous pour créer une nouvelle catégorie.
    </p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <label for="name">Nom de la catégorie</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Exemple : Roman, Science, Histoire..."
            required
        >

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
            placeholder="Décrivez brièvement cette catégorie..."
        >{{ old('description') }}</textarea>

        <div class="form-actions">
            <button type="submit" class="submit-button">
                <i data-lucide="save"></i>
                Enregistrer
            </button>

            <a href="{{ route('categories.index') }}" class="cancel">
                Annuler
            </a>
        </div>
    </form>

</div>

<script>
    const themeButton = document.getElementById('theme-toggle');
    const themeLabel = document.getElementById('theme-label');

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('bibliomanager-theme', theme);

        themeLabel.textContent = theme === 'dark'
            ? 'Mode clair'
            : 'Mode sombre';

        themeButton.querySelector('i').setAttribute(
            'data-lucide',
            theme === 'dark' ? 'sun' : 'moon'
        );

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
