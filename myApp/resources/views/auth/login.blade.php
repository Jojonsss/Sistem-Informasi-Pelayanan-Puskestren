<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Puskestren</title>

    <style>
        :root {
            --primary: #047857;
            --primary-light: #10b981;
            --bg: #f4f7f6;
            --text: #19352e;
            --muted: #64746d;
            --border: #d5e0da;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #ffffff;
            border: 1px solid #e2ebe6;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(18, 53, 43, 0.08);
        }

        .login-header {
            background: linear-gradient(120deg, var(--primary), var(--primary-light));
            color: #ffffff;
            padding: 26px 30px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.2);
            display: grid;
            place-items: center;
            font-size: 22px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .login-header h1 {
            margin: 0 0 4px;
            font-size: 21px;
        }

        .login-header p {
            margin: 0;
            font-size: 13px;
            opacity: 0.92;
        }

        .login-body {
            padding: 28px 30px 30px;
        }

        label {
            display: block;
            margin-top: 14px;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 13.5px;
        }

        input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font: inherit;
            font-size: 14px;
        }

        input:focus {
            outline: 2px solid rgba(16, 185, 129, 0.25);
            border-color: var(--primary-light);
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 12px;
            border: none;
            border-radius: 9px;
            background: var(--primary);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.15s;
        }

        button:hover {
            opacity: 0.92;
        }

        .error {
            margin-bottom: 14px;
            padding: 11px 14px;
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 9px;
            font-size: 13.5px;
        }
    </style>
</head>

<body>

<div class="login-card">
    <div class="login-header">
        <div class="brand-icon">✚</div>
        <div>
            <h1>Login Puskestren</h1>
            <p>Sistem Informasi Pelayanan Puskestren</p>
        </div>
    </div>

    <div class="login-body">
        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                required
                autofocus
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >

            <button type="submit">
                Masuk ke Sistem
            </button>
        </form>
    </div>
</div>

</body>
</html>
