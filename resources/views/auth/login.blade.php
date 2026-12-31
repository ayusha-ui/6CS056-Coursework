<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in — Dhun</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0b0b0f;
            --surface: #15151c;
            --border: #ffffff14;
            --text: #f4f4f7;
            --muted: #8e8e9e;
            --accent: #c6ff55;
            --glow: #7a3cff;
        }
        body {
            font-family: 'Space Grotesk', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            inset: -20%;
            z-index: -1;
            background:
                radial-gradient(circle at 20% 20%, #7a3cff40, transparent 40%),
                radial-gradient(circle at 80% 70%, #c6ff5525, transparent 35%);
            opacity: 0.6;
            animation: drift 18s ease-in-out infinite alternate;
        }
        @keyframes drift { to { transform: translate(4%, 3%) scale(1.05); } }

        .card {
            width: min(420px, 92%);
            background: color-mix(in srgb, var(--surface) 90%, transparent);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px 36px;
            backdrop-filter: blur(16px);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }
        .logo {
            text-align: center;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -1.5px;
            margin-bottom: 8px;
        }
        .logo span { color: var(--accent); }
        .subtitle {
            text-align: center;
            color: var(--muted);
            font-size: 15px;
            margin-bottom: 32px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            margin-bottom: 8px;
        }
        .field { margin-bottom: 20px; }
        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 14px 18px;
            border-radius: 14px;
            border: 1px solid #ffffff18;
            background: #0f0f14;
            color: white;
            font: inherit;
            font-size: 15px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px #c6ff5525;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
            font-size: 14px;
            color: var(--muted);
        }
        .remember input { accent-color: var(--accent); width: 16px; height: 16px; }
        .btn {
            width: 100%;
            padding: 15px;
            border: 0;
            border-radius: 14px;
            background: var(--accent);
            color: #0b0b0f;
            font: inherit;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 0 28px #c6ff5540;
        }
        .footer {
            text-align: center;
            margin-top: 28px;
            font-size: 14px;
            color: var(--muted);
        }
        .footer a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }
        .footer a:hover { text-decoration: underline; }
        .error {
            background: #ff4d4d15;
            border: 1px solid #ff4d4d40;
            color: #ff8a8a;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
        }
        @media (prefers-reduced-motion: reduce) {
            body::before { animation: none; }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">dhun<span>.</span></div>
        <p class="subtitle">Welcome back. Log in to your music world.</p>

        {{-- Laravel error example --}}
        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
            </div>

            <div class="remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember" style="margin:0;color:inherit;">Remember me</label>
            </div>

            <button type="submit" class="btn">Log in →</button>
        </form>

        <div class="footer">
            Don’t have an account?
            <a href="{{ route('register') }}">Join Dhun</a>
        </div>
    </div>
</body>
</html>