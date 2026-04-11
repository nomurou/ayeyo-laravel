<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>新規登録 | AYEYO Laravel</title>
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
            max-width: 460px;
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
        <h1>新規登録</h1>
        <p class="sub">Laravel版 AYEYO のユーザーを作成します</p>

        @if ($errors->any())
            <div class="flash">
                入力内容を確認してください。
            </div>
        @endif

        <form method="POST" action="/register">
            @csrf

            <div class="field">
                <label for="email">email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="test@example.com"
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="username">username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="testuser1"
                >
                @error('username')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="display_name">display name</label>
                <input
                    id="display_name"
                    type="text"
                    name="display_name"
                    value="{{ old('display_name') }}"
                    placeholder="テストユーザー"
                >
                @error('display_name')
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

            <div class="field">
                <label for="password_confirmation">password 確認</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="password123"
                >
            </div>

            <button type="submit" class="btn">登録する</button>
        </form>

        <p class="link">
            すでにアカウントがある場合は <a href="/login">ログイン</a>
        </p>
    </div>
</body>
</html>
