<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Inventory Control</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Inter, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,.05);
        }

        .logo {
            width: 50px;
            height: 50px;
            background: #2563eb;
            color: white;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 24px;
            margin-bottom: 25px;
        }

        h2 { font-size: 22px; margin-bottom: 8px; }
        p { font-size: 13px; color: #64748b; }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin: 20px 0 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            font-size: 13px;
        }

        button {
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            padding: 13px;
            border-radius: 8px;
            margin-top: 25px;
            font-weight: 600;
            cursor: pointer;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="logo">▦</div>

    <h2>Inventory Control</h2>

    <p>Silakan login untuk mengakses sistem inventory.</p>

    @if($errors->any())
        <div class="error" style="margin-top:15px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="nama@email.com"
            required
            autofocus
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <button type="submit">Sign In</button>
    </form>

</div>

</body>
</html>