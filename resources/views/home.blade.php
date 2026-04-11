<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ホーム | AYEYO Laravel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: sans-serif;
            background: #f7f1e8;
            color: #292524;
            padding: 48px 16px;
            box-sizing: border-box;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
        }

        h1 {
            margin: 0;
            font-size: 42px;
        }

        .card {
            margin-top: 28px;
            padding: 24px;
            border-radius: 24px;
            border: 1px solid #e7e5e4;
            background: #fffaf2;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        .label {
            color: #78716c;
            font-size: 14px;
        }

        .value {
            margin-top: 10px;
            font-size: 28px;
            font-weight: 700;
        }

        .sub {
            margin-top: 8px;
            color: #78716c;
            font-size: 14px;
        }

        .actions {
            margin-top: 24px;
        }

        button {
            padding: 12px 18px;
            border: 1px solid #d6d3d1;
            border-radius: 999px;
            background: #ffffff;
            color: #44403c;
            cursor: pointer;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>AYEYO</h1>

        <div class="card">
            <div class="label">ようこそ</div>
            <div class="value">{{ $user->display_name }}</div>
            <div class="sub">username: {{ $user->username }}</div>
            <div class="sub">email: {{ $user->email }}</div>
        </div>

        <div class="actions">
            <form method="POST" action="/logout">
                @csrf
                <button type="submit">ログアウト</button>
            </form>
        </div>
    </div>
</body>
</html>
