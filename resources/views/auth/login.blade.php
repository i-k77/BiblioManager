
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | BiblioManager</title>

    <script>
        const savedTheme = localStorage.getItem('bibliomanager-theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --bg: #F5F3F8;
            --surface: #FFFFFF;
            --text: #342B40;
            --heading: #32105F;
            --muted: #81778D;
            --border: #E9E2F0;
            --soft: #F7F3FA;
            --shadow: rgba(50, 16, 95, .08);
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --input: #FFFFFF;
        }

        html[data-theme="dark"] {
            --bg: #11101A;
            --surface: #201B2B;
            --text: #EAE4F1;
            --heading: #E8D7FA;
            --muted: #B5A9C2;
            --border: #393047;
            --soft: #2A2437;
            --shadow: rgba(0, 0, 0, .25);
            --primary: #A77AD5;
            --primary-hover: #BD94E7;
            --accent: #382B49;
            --input: #2A2437;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background:
                radial-gradient(circle at top left, var(--accent), transparent 40%),
                var(--bg);
            color: var(--text);
            transition: background .3s, color .3s;
        }

        .login-container {
            position: relative;
            width: 100%;
            max-width: 440px;
            padding: 42px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 12px 40px var(--shadow);
        }

        .theme-toggle {
            position: absolute;
            top: 17px;
            right: 17px;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--soft);
            color: var(--text);
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .theme-toggle:hover {
            background: var(--accent);
        }

        .theme-toggle i {
            width: 16px;
            height: 16px;
        }

        .logo {
            text-align: center;
            margin-bottom: 18px;
            padding-top: 28px;
        }

        .logo img {
            display: block;
            width: 210px;
            max-width: 100%;
            height: auto;
            margin: 0 auto 15px;
        }

        h1 {
            color: var(--heading);
            text-align: center;
            margin-bottom: 10px;
            font-size: 29px;
        }

        .subtitle {
            text-align: center;
            color: var(--muted);
            margin-bottom: 30px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: var(--text);
            font-weight: 600;
            font-size: 14px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--muted);
            pointer-events: none;
        }

        input {
            width: 100%;
            padding: 14px 14px 14px 42px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-size: 14px;
            background: var(--input);
            color: var(--text);
            transition: border .2s, box-shadow .2s;
        }

        input::placeholder {
            color: var(--muted);
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--accent);
        }

        .submit-button {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            padding: 14px;
            margin-top: 8px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .submit-button:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        .submit-button i {
            width: 18px;
            height: 18px;
        }

        .error-box {
            padding: 13px 15px;
            margin-bottom: 22px;
            border: 1px solid #E5A4AE;
            border-radius: 9px;
            background: #FCECEF;
            color: #A5263D;
            font-size: 13px;
            line-height: 1.6;
        }

        html[data-theme="dark"] .error-box {
            background: #43232F;
            border-color: #784052;
            color: #FFC4D0;
        }

        .error-box p + p {
            margin-top: 5px;
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 23px;
            color: var(--muted);
            text-decoration: none;
            font-size: 13px;
        }

        .back-link:hover {
            color: var(--primary);
        }

        .back-link i {
            width: 16px;
            height: 16px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 32px 22px;
            }

            .logo img {
                width: 180px;
            }

            h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <button type="button" class="theme-toggle" id="themeToggle">
        <i data-lucide="moon"></i>
        <span>Mode sombre</span>
    </button>

    <div class="logo">
        <img src="{{ asset('images/logo.svg') }}" alt="Logo BiblioManager">
    </div>

    <h1>Bienvenue !</h1>
    <p class="subtitle">Connectez-vous à votre espace</p>

    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Adresse e-mail</label>

            <div class="input-wrapper">
                <i data-lucide="mail"></i>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="exemple@email.com"
                    required
                    autofocus
                >
            </div>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>

            <div class="input-wrapper">
                <i data-lucide="lock"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Votre mot de passe"
                    required
                >
            </div>
        </div>

        <button type="submit" class="submit-button">
            <i data-lucide="log-in"></i>
            Se connecter
        </button>
    </form>

    <a href="/" class="back-link">
        <i data-lucide="arrow-left"></i>
        Retour à l'accueil
    </a>

</div>

<script>
    const themeToggle = document.getElementById('themeToggle');

    function updateThemeButton() {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        themeToggle.innerHTML = currentTheme === 'dark'
            ? '<i data-lucide="sun"></i><span>Mode clair</span>'
            : '<i data-lucide="moon"></i><span>Mode sombre</span>';

        lucide.createIcons();
    }

    updateThemeButton();

    themeToggle.addEventListener('click', function () {
        const currentTheme =
            document.documentElement.getAttribute('data-theme');

        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('bibliomanager-theme', newTheme);

        updateThemeButton();
    });

    lucide.createIcons();
</script>

</body>
</html>
