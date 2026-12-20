
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes notifications | BiblioManager</title>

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
            --shadow: #32105F12;
            --header: #17152B;
            --primary: #54218A;
            --primary-hover: #6B32A5;
            --accent: #EDE3F7;
            --success-bg: #DCFCE7;
            --success-text: #166534;
            --danger-bg: #FEE2E2;
            --danger-text: #B42332;
            --danger: #B42332;
            --unread-bg: #F7F3FA;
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
            --danger-bg: #451F2B;
            --danger-text: #FCA5A5;
            --danger: #D94B5B;
            --unread-bg: #2A2437;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            transition: background .3s, color .3s;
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

        .topbar-logo {
            display: block;
            width: 170px;
            max-width: 100%;
            height: auto;
            border-radius: 9px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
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
            transition: .2s;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .header-actions a:hover,
        .theme-button:hover {
            background: #59317E;
        }

        .container {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover { text-decoration: underline; }

        .top-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .top-section h2 {
            color: var(--heading);
            margin: 0;
        }

        .count {
            background: var(--accent);
            color: var(--primary);
            padding: 9px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
            white-space: nowrap;
        }

        .notification {
            background: var(--surface);
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 16px;
            box-shadow: 0 3px 12px var(--shadow);
            border: 1px solid var(--border);
            border-left: 5px solid var(--primary);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            transition: .2s;
        }

        .notification.unread { background: var(--unread-bg); }
        .notification.danger { border-left-color: var(--danger); }

        .notification-content { flex: 1; min-width: 0; }

        .notification h3 {
            margin: 0 0 10px;
            color: var(--heading);
            font-size: 17px;
        }

        .notification p {
            color: var(--muted);
            line-height: 1.6;
            margin: 0 0 10px;
        }

        .notification small { color: var(--muted); }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .badge.unread {
            background: var(--accent);
            color: var(--primary);
        }

        .badge.read {
            background: var(--soft);
            color: var(--muted);
            border: 1px solid var(--border);
        }

        .badge.danger {
            background: var(--danger-bg);
            color: var(--danger-text);
        }

        .actions { display: flex; flex-direction: column; gap: 10px; }

        .button,
        .read-all-button {
            border: none;
            border-radius: 7px;
            padding: 11px 15px;
            cursor: pointer;
            font-weight: bold;
            font-size: 13px;
            transition: .2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .read-button,
        .read-all-button {
            background: var(--primary);
            color: white;
        }

        .read-button:hover,
        .read-all-button:hover {
            background: var(--primary-hover);
        }

        .empty {
            background: var(--surface);
            padding: 50px 20px;
            text-align: center;
            border-radius: 12px;
            color: var(--muted);
            border: 1px solid var(--border);
            box-shadow: 0 3px 12px var(--shadow);
        }

        .empty-icon {
            width: 48px;
            height: 48px;
            color: var(--primary);
            margin-bottom: 12px;
        }

        .empty h3 {
            color: var(--heading);
            margin-bottom: 10px;
        }

        .success {
            background: var(--success-bg);
            color: var(--success-text);
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .notification-actions { margin-bottom: 20px; }

        @media (max-width: 650px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar-logo { width: 145px; }

            .header-actions { width: 100%; }

            .header-actions a,
            .theme-button { flex: 1; }

            .notification {
                flex-direction: column;
                align-items: flex-start;
            }

            .actions,
            .actions form,
            .read-button { width: 100%; }

            .top-section {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header>
    <img src="{{ asset('images/logo.svg') }}"
         alt="Logo BiblioManager"
         class="topbar-logo">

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

    @if(session('success'))
        <div class="success">
            <i data-lucide="check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="top-section">
        <h2>Centre de notifications</h2>

        <span class="count">
            {{ $unreadCount }} non lue(s)
        </span>
    </div>

    @if($unreadCount > 0)
        <div class="notification-actions">
            <form method="POST" action="{{ route('notifications.readAll') }}">
                @csrf
                @method('PATCH')

                <button type="submit" class="read-all-button">
                    <i data-lucide="check-check"></i>
                    Tout marquer comme lu
                </button>
            </form>
        </div>
    @endif

    <div style="margin-top: 25px;">

        @forelse($notifications as $notification)

            <article class="notification
                {{ !$notification->is_read ? 'unread' : '' }}
                {{ $notification->type === 'danger' ? 'danger' : '' }}">

                <div class="notification-content">

                    @if($notification->type === 'danger')
                        <span class="badge danger">
                            <i data-lucide="alert-triangle"></i>
                            Retard
                        </span>
                    @elseif(!$notification->is_read)
                        <span class="badge unread">
                            <i data-lucide="bell"></i>
                            Nouvelle
                        </span>
                    @else
                        <span class="badge read">
                            <i data-lucide="check"></i>
                            Lue
                        </span>
                    @endif

                    <h3>{{ $notification->title }}</h3>

                    <p>{{ $notification->message }}</p>

                    @if($notification->loan)
                        <small>
                            <strong>Livre :</strong>
                            {{ $notification->loan->book->title ?? 'Indisponible' }}
                        </small>
                    @endif

                    <br>

                    <small>
                        <i data-lucide="clock" style="width:13px;height:13px;vertical-align:middle;"></i>
                        {{ $notification->created_at->format('d/m/Y à H:i') }}
                    </small>

                </div>

                @if(!$notification->is_read)
                    <div class="actions">
                        <form method="POST"
                              action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="button read-button">
                                <i data-lucide="check"></i>
                                Marquer comme lue
                            </button>
                        </form>
                    </div>
                @endif

            </article>

        @empty

            <div class="empty">
                <i data-lucide="bell-off" class="empty-icon"></i>
                <h3>Aucune notification</h3>
                <p>Vous n'avez aucune notification pour le moment.</p>
            </div>

        @endforelse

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
