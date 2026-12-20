
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un adhérent - BiblioManager</title>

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
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --shadow: #32105F12;
            --danger: #DC2626;
        }

        [data-theme="dark"] {
            --background: #11101A;
            --surface: #201B2B;
            --text: #EAE4F1;
            --heading: #E8D7FA;
            --muted: #B5A9C2;
            --border: #393047;
            --soft: #2A2437;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --shadow: #00000035;
            --danger: #FCA5A5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: background 0.3s, color 0.3s;
        }

        .container {
            max-width: 750px;
            margin: 35px auto;
            padding: 35px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 5px 22px var(--shadow);
            transition: background 0.3s, border 0.3s;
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
            transition: color 0.2s;
        }

        .back:hover {
            color: var(--primary-hover);
        }

        .theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 10px 15px;
            background: var(--soft);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            transition: background 0.2s;
        }

        .theme-toggle:hover {
            background: var(--accent);
        }

        h1 {
            color: var(--heading);
            margin: 0 0 8px;
            font-size: 27px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            margin: 0 0 28px;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
            color: var(--text);
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface);
            color: var(--text);
            font-family: Arial, sans-serif;
            font-size: 14px;
            transition: border 0.2s, box-shadow 0.2s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--accent);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        input::placeholder,
        textarea::placeholder {
            color: var(--muted);
        }

        .error {
            color: var(--danger);
            background: #DC262610;
            border: 1px solid #DC262640;
            padding: 14px 16px;
            border-radius: 9px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .error ul {
            padding-left: 20px;
            margin-bottom: 0;
        }

        .submit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-top: 28px;
            padding: 13px 22px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: background 0.2s, transform 0.2s;
        }

        .submit-btn:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .submit-btn i {
            width: 17px;
            height: 17px;
        }

        .back i,
        .theme-toggle i {
            width: 17px;
            height: 17px;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .container {
                margin: 15px auto;
                padding: 22px;
            }

            .top-bar {
                align-items: stretch;
                flex-direction: column;
            }

            .theme-toggle {
                width: 100%;
            }

            h1 {
                font-size: 23px;
            }

            .submit-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <a href="{{ route('members.index') }}" class="back">
            <i data-lucide="arrow-left"></i>
            Retour aux adhérents
        </a>

        <button type="button" class="theme-toggle" id="themeToggle">
            <i data-lucide="moon" id="themeIcon"></i>
            <span id="themeText">Mode sombre</span>
        </button>
    </div>

    <h1>Ajouter un adhérent</h1>
    <p class="subtitle">Remplissez les informations pour enregistrer un nouvel adhérent.</p>

    @if ($errors->any())
        <div class="error">
            <strong>Veuillez corriger les erreurs :</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('members.store') }}" method="POST">
        @csrf

        <label for="first_name">Prénom</label>
        <input
            type="text"
            name="first_name"
            id="first_name"
            value="{{ old('first_name') }}"
            required
        >

        <label for="last_name">Nom</label>
        <input
            type="text"
            name="last_name"
            id="last_name"
            value="{{ old('last_name') }}"
            required
        >

        <label for="email">Email</label>
        <input
            type="email"
            name="email"
            id="email"
            value="{{ old('email') }}"
            required
        >

        <label for="phone">Téléphone</label>
        <input
            type="text"
            name="phone"
            id="phone"
            value="{{ old('phone') }}"
        >

        <label for="address">Adresse</label>
        <textarea
            name="address"
            id="address"
            rows="3"
        >{{ old('address') }}</textarea>

        <label for="registration_date">Date d'inscription</label>
        <input
            type="date"
            name="registration_date"
            id="registration_date"
            value="{{ old('registration_date', date('Y-m-d')) }}"
            required
        >

        <button type="submit" class="submit-btn">
            <i data-lucide="user-plus"></i>
            Enregistrer l'adhérent
        </button>
    </form>

</div>

<script>
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const themeText = document.getElementById('themeText');

    function updateThemeButton() {
        const currentTheme = document.documentElement.getAttribute('data-theme');

        themeIcon.setAttribute(
            'data-lucide',
            currentTheme === 'dark' ? 'sun' : 'moon'
        );

        themeText.textContent = currentTheme === 'dark'
            ? 'Mode clair'
            : 'Mode sombre';

        lucide.createIcons();
    }

    themeToggle.addEventListener('click', function () {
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
