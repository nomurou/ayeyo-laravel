<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ログイン | AYEYO Laravel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: sans-serif;
            background: #111111;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            box-sizing: border-box;
        }

        .card {
            width: 100%;
            max-width: 420px;
        }

        h1 {
            font-size: 32px;
            margin: 0 0 8px;
        }

        .sub {
            color: #a1a1aa;
            margin: 0 0 28px;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 10px;
            border: 1px solid #3f3f46;
            background: #18181b;
            color: #ffffff;
            box-sizing: border-box;
            font-size: 16px;
        }

        input:focus {
            outline: none;
            border-color: #ffffff;
        }

        .error {
            color: #f87171;
            font-size: 14px;
            margin-top: 8px;
        }

        .btn {
            width: 100%;
            padding: 14px 16px;
            border: none;
            border-radius: 10px;
            background: #ffffff;
            color: #111111;
            font-weight: 700;
            cursor: pointer;
            font-size: 16px;
        }

        .link {
            margin-top: 18px;
            color: #a1a1aa;
            font-size: 14px;
        }

        .link a {
            color: #ffffff;
            text-decoration: none;
        }

        .flash {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #27272a;
            color: #f4f4f5;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>ログイン</h1>
        <p class="sub">username または email と password を入力してください</p>

        @if ($errors->any())
            <div class="flash">
                入力内容を確認してください。
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="field">
                <label for="login">username / email</label>
                <input
                    id="login"
                    type="text"
                    name="login"
                    value="{{ old('login') }}"
                    placeholder="testuser1"
                >
                @error('login')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="password123"
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">ログイン</button>
        </form>

        <p class="link">
            アカウントがない場合は <a href="/register">新規登録</a>
        </p>
    </div>
</body>
</html>
