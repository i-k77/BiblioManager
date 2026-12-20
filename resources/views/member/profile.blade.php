
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil | BiblioManager</title>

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
            --header: #17152B;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --input: #FFFFFF;
            --success-bg: #DCFCE7;
            --success-text: #166534;
            --error: #B42332;
            --shadow: #32105F12;
            --accent: #EDE3F7;
        }

        [data-theme="dark"] {
            --background: #11101A;
            --surface: #201B2B;
            --text: #EAE4F1;
            --heading: #E8D7FA;
            --muted: #B5A9C2;
            --border: #393047;
            --soft: #2A2437;
            --header: #171325;
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --input: #2A2437;
            --success-bg: #183C30;
            --success-text: #86EFAC;
            --error: #FCA5A5;
            --shadow: #00000035;
            --accent: #382B49;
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
            padding: 22px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 4px 18px #17152B25;
        }

        .topbar-logo {
            width: 170px;
            max-width: 100%;
            height: auto;
            border-radius: 9px;
        }

        .header-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .header-actions a,
        .theme-button {
            color: white;
            text-decoration: none;
            font-weight: bold;
            background: #38264F;
            border: 1px solid #60477C;
            padding: 10px 14px;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: 0.2s;
        }

        .header-actions a:hover,
        .theme-button:hover {
            background: #59317E;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover {
            color: var(--primary-hover);
        }

        .card {
            background: var(--surface);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid var(--border);
            border-top: 4px solid var(--primary);
            box-shadow: 0 4px 18px var(--shadow);
            margin-bottom: 25px;
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--heading);
            margin-top: 0;
            font-size: 23px;
        }

        .card-title i {
            width: 24px;
            height: 24px;
            color: var(--primary);
        }

        .description {
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--heading);
            font-weight: bold;
            font-size: 14px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--input);
            color: var(--text);
            font-size: 14px;
            font-family: Arial, sans-serif;
            pointer-events: auto;
            user-select: text;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px #54218A20;
        }

        input::placeholder,
        textarea::placeholder {
            color: var(--muted);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .error {
            color: var(--error);
            font-size: 13px;
            margin-top: 6px;
        }

        .success {
            display: flex;
            align-items: center;
            gap: 9px;
            background: var(--success-bg);
            color: var(--success-text);
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .save-button,
        .cancel-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .save-button {
            background: var(--primary);
            color: white;
        }

        .save-button:hover {
            background: var(--primary-hover);
        }

        .cancel-button {
            background: var(--background);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .cancel-button:hover {
            background: var(--accent);
        }

        .password-card {
            margin-top: 25px;
        }

        .password-hint {
            color: var(--muted);
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 22px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar-logo {
                width: 145px;
            }

            .header-actions {
                width: 100%;
            }

            .header-actions a,
            .theme-button {
                flex: 1;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .card {
                padding: 22px;
            }

            .buttons {
                flex-direction: column;
            }

            .save-button,
            .cancel-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<header>
    <img
        src="{{ asset('images/logo.svg') }}"
        alt="Logo BiblioManager"
        class="topbar-logo"
    >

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

<main class="container">

    <a href="{{ route('member.dashboard') }}" class="back">
        <i data-lucide="arrow-left"></i>
        Retour à mon espace
    </a>

    <!-- Informations personnelles -->
    <div class="card">

        <h1 class="card-title">
            <i data-lucide="user-round"></i>
            Mon profil
        </h1>

        <p class="description">
            Consultez et modifiez vos informations personnelles.
        </p>

        @if(session('success'))
            <div class="success">
                <i data-lucide="check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('member.profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="form-row">

                <div class="form-group">
                    <label for="first_name">Prénom *</label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        value="{{ old('first_name', $member->first_name) }}"
                        required
                    >
                    @error('first_name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="last_name">Nom *</label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        value="{{ old('last_name', $member->last_name) }}"
                        required
                    >
                    @error('last_name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Téléphone</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="{{ old('phone', $member->phone) }}"
                    placeholder="Votre numéro de téléphone"
                >
                @error('phone')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="address">Adresse</label>
                <textarea
                    id="address"
                    name="address"
                    placeholder="Votre adresse complète"
                >{{ old('address', $member->address) }}</textarea>
                @error('address')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit" class="save-button">
                    <i data-lucide="save"></i>
                    Enregistrer les modifications
                </button>

                <a href="{{ route('member.dashboard') }}" class="cancel-button">
                    <i data-lucide="x"></i>
                    Annuler
                </a>
            </div>

        </form>

    </div>

    <!-- Changement du mot de passe -->
    <div class="card password-card">

        <h1 class="card-title">
            <i data-lucide="lock-keyhole"></i>
            Changer mon mot de passe
        </h1>

        <p class="description">
            Vous pouvez modifier votre mot de passe pour sécuriser votre compte.
        </p>

        @if(session('password_success'))
            <div class="success">
                <i data-lucide="check-circle"></i>
                {{ session('password_success') }}
            </div>
        @endif

        <p class="password-hint">
            Votre nouveau mot de passe doit contenir au moins 8 caractères.
        </p>

        <form method="POST" action="{{ route('member.profile.password') }}">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="current_password">Ancien mot de passe *</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    required
                >
                @error('current_password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Nouveau mot de passe *</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    required
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Confirmer le nouveau mot de passe *
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div class="buttons">
                <button type="submit" class="save-button">
                    <i data-lucide="lock"></i>
                    Modifier mon mot de passe
                </button>
            </div>

        </form>

    </div>

</main>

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
