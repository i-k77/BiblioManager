
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvel emprunt | BiblioManager</title>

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
            --input-bg: #FFFFFF;
            --notice-bg: #FFF2D8;
            --notice-text: #8B5C13;
            --error-bg: #FCE8EB;
            --error-text: #9F2336;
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
            --input-bg: #2A2437;
            --notice-bg: #49391F;
            --notice-text: #F6D99B;
            --error-bg: #482630;
            --error-text: #FFC4CE;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            margin: 0;
            min-height: 100vh;
            padding: 35px 20px;
            transition: background 0.3s, color 0.3s;
        }

        .container {
            max-width: 680px;
            margin: 25px auto;
            padding: 32px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 5px 22px var(--shadow);
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        h1 {
            color: var(--heading);
            font-size: 25px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        h1 i {
            width: 25px;
            height: 25px;
        }

        .subtitle {
            color: var(--muted);
            line-height: 1.6;
            margin: 0 0 25px;
            font-size: 14px;
        }

        .theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 14px;
            background: var(--soft);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            transition: 0.2s;
        }

        .theme-toggle:hover {
            background: var(--accent);
        }

        .theme-toggle i {
            width: 17px;
            height: 17px;
        }

        .notice {
            background: var(--notice-bg);
            color: var(--notice-text);
            padding: 15px 17px;
            border-radius: 10px;
            margin: 18px 0;
            border: 1px solid var(--border);
            font-size: 14px;
            line-height: 1.6;
        }

        .notice strong,
        .notice li {
            color: var(--notice-text);
        }

        .notice ul {
            margin-bottom: 0;
        }

        .form-group {
            margin-top: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
            color: var(--heading);
        }

        input,
        select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--input-bg);
            color: var(--text);
            font-family: Arial, sans-serif;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus,
        select:focus {
            outline: 2px solid var(--primary);
            border-color: var(--primary);
        }

        input::placeholder {
            color: var(--muted);
        }

        .error {
            color: var(--error-text);
            font-size: 13px;
            margin-top: 7px;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 28px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn:hover {
            background: var(--primary-hover);
        }

        .btn i {
            width: 17px;
            height: 17px;
        }

        .btn:disabled {
            background: var(--muted);
            cursor: not-allowed;
            opacity: 0.7;
        }

        .cancel {
            background: var(--soft);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .cancel:hover {
            background: var(--accent);
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 22px;
                margin: 10px auto;
            }

            .top-bar {
                align-items: flex-start;
            }

            .theme-toggle {
                width: 100%;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <h1>
            <i data-lucide="book-plus"></i>
            Enregistrer un emprunt
        </h1>

        <button type="button" class="theme-toggle" id="theme-toggle">
            <i data-lucide="moon"></i>
            <span>Mode sombre</span>
        </button>
    </div>

    <p class="subtitle">
        Remplissez les informations ci-dessous pour enregistrer un nouvel emprunt.
    </p>

    @if($errors->any())
        <div class="notice">
            <strong>Veuillez corriger les erreurs :</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($books->isEmpty() || $members->isEmpty())
        <div class="notice">
            Pour enregistrer un emprunt, il faut au moins un livre
            et un adhérent dans la bibliothèque.
        </div>
    @endif

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="book_id">Livre</label>

            <select name="book_id" id="book_id" required>
                <option value="">-- Choisir un livre --</option>

                @foreach($books as $book)
                    <option value="{{ $book->id }}"
                        {{ old('book_id') == $book->id ? 'selected' : '' }}>
                        {{ $book->title }} (Quantité : {{ $book->quantity }})
                    </option>
                @endforeach
            </select>

            @error('book_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="member_id">Adhérent</label>

            <select name="member_id" id="member_id" required>
                <option value="">-- Choisir un adhérent --</option>

                @foreach($members as $member)
                    <option value="{{ $member->id }}"
                        {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->first_name }} {{ $member->last_name }}
                    </option>
                @endforeach
            </select>

            @error('member_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="loan_date">Date d'emprunt</label>

            <input
                type="date"
                name="loan_date"
                id="loan_date"
                value="{{ old('loan_date', date('Y-m-d')) }}"
                required
            >

            @error('loan_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="due_date">Date de retour prévue</label>

            <input
                type="date"
                name="due_date"
                id="due_date"
                value="{{ old('due_date') }}"
                required
            >

            @error('due_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="actions">
            <button
                type="submit"
                class="btn"
                {{ $books->isEmpty() || $members->isEmpty() ? 'disabled' : '' }}
            >
                <i data-lucide="save"></i>
                Enregistrer l'emprunt
            </button>

            <a href="{{ route('loans.index') }}" class="btn cancel">
                <i data-lucide="arrow-left"></i>
                Annuler
            </a>
        </div>

    </form>

</div>

<script>
    const themeToggle = document.getElementById('theme-toggle');

    function updateThemeButton() {
        const currentTheme = document.documentElement.getAttribute('data-theme');

        themeToggle.innerHTML = currentTheme === 'dark'
            ? '<i data-lucide="sun"></i><span>Mode clair</span>'
            : '<i data-lucide="moon"></i><span>Mode sombre</span>';

        lucide.createIcons();
    }

    updateThemeButton();
    lucide.createIcons();

    themeToggle.addEventListener('click', function () {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('bibliomanager-theme', newTheme);

        updateThemeButton();
    });
</script>

</body>
</html>
