
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un emprunt | BiblioManager</title>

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
            margin-bottom: 22px;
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
            font-size: 14px;
            line-height: 1.6;
            margin: -10px 0 25px;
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
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .theme-toggle:hover {
            background: var(--accent);
        }

        .theme-toggle i {
            width: 17px;
            height: 17px;
        }

        .error {
            color: var(--error-text);
            font-size: 14px;
            margin-bottom: 20px;
            padding: 14px 16px;
            background: var(--error-bg);
            border: 1px solid var(--border);
            border-radius: 9px;
        }

        .error ul {
            padding-left: 20px;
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
            transition: border 0.2s, box-shadow 0.2s;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--accent);
        }

        .buttons {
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
            text-align: center;
            transition: background 0.2s;
        }

        .btn:hover {
            background: var(--primary-hover);
        }

        .btn i {
            width: 17px;
            height: 17px;
        }

        .btn-cancel {
            background: var(--soft);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-cancel:hover {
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

            h1 {
                font-size: 22px;
            }

            .buttons {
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
            <i data-lucide="file-pen-line"></i>
            Modifier un emprunt
        </h1>

        <button type="button" class="theme-toggle" id="themeToggle">
            <i data-lucide="moon"></i>
            <span>Mode sombre</span>
        </button>
    </div>

    <p class="subtitle">
        Modifiez les informations de cet emprunt puis enregistrez vos changements.
    </p>

    @if($errors->any())
        <div class="error">
            <strong>Veuillez corriger les erreurs :</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('loans.update', $loan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="book_id">Livre</label>

            <select name="book_id" id="book_id" required>
                @foreach($books as $book)
                    <option value="{{ $book->id }}"
                        {{ old('book_id', $loan->book_id) == $book->id ? 'selected' : '' }}>
                        {{ $book->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="member_id">Adhérent</label>

            <select name="member_id" id="member_id" required>
                @foreach($members as $member)
                    <option value="{{ $member->id }}"
                        {{ old('member_id', $loan->member_id) == $member->id ? 'selected' : '' }}>
                        {{ $member->first_name }} {{ $member->last_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="loan_date">Date d'emprunt</label>

            <input
                type="date"
                name="loan_date"
                id="loan_date"
                value="{{ old('loan_date', $loan->loan_date->format('Y-m-d')) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="due_date">Date de retour prévue</label>

            <input
                type="date"
                name="due_date"
                id="due_date"
                value="{{ old('due_date', $loan->due_date->format('Y-m-d')) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="return_date">Date de retour réelle</label>

            <input
                type="date"
                name="return_date"
                id="return_date"
                value="{{ old('return_date', $loan->return_date?->format('Y-m-d')) }}"
            >
        </div>

        <div class="form-group">
            <label for="status">Statut</label>

            <select name="status" id="status" required>
                <option value="borrowed"
                    {{ old('status', $loan->status) == 'borrowed' ? 'selected' : '' }}>
                    En cours
                </option>

                <option value="returned"
                    {{ old('status', $loan->status) == 'returned' ? 'selected' : '' }}>
                    Retourné
                </option>
            </select>
        </div>

        <div class="buttons">
            <button type="submit" class="btn">
                <i data-lucide="save"></i>
                Enregistrer les modifications
            </button>

            <a href="{{ route('loans.index') }}" class="btn btn-cancel">
                <i data-lucide="arrow-left"></i>
                Annuler
            </a>
        </div>
    </form>

</div>

<script>
    const themeToggle = document.getElementById('themeToggle');

    function updateThemeButton() {
        const currentTheme = document.documentElement.getAttribute('data-theme');

        themeToggle.innerHTML = currentTheme === 'dark'
            ? '<i data-lucide="sun"></i><span>Mode clair</span>'
            : '<i data-lucide="moon"></i><span>Mode sombre</span>';

        lucide.createIcons();
    }

    lucide.createIcons();
    updateThemeButton();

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
