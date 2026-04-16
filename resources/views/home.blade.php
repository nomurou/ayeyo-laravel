<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>ホーム | AYEYO Laravel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * {
            box-sizing: border-box;
        }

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
            max-width: 820px;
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
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .link-btn,
        button {
            padding: 12px 18px;
            border: 1px solid #d6d3d1;
            border-radius: 999px;
            background: #ffffff;
            color: #44403c;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }

        .list-title {
            margin: 0 0 12px;
            font-size: 20px;
        }

        .food-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .food-item {
            background: #ffffff;
            border: 1px solid #ece7e1;
            border-radius: 16px;
            padding: 14px 16px;
            margin-bottom: 10px;
        }

        .food-name {
            font-size: 16px;
            font-weight: 700;
        }

        .food-kcal {
            margin-top: 6px;
            font-size: 13px;
            color: #78716c;
        }

        .badge-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: #f2ece4;
            color: #5f5548;
            font-size: 12px;
            font-weight: 700;
        }

        .empty {
            color: #78716c;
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

        <div class="card">
            <h2 class="list-title">今日の登録食材</h2>
            <div class="sub">今日 ({{ $today }}) に登録した食材です</div>

            @if ($todayItems->count() > 0)
            <ul class="food-list" style="margin-top: 16px;">
                @foreach ($todayItems as $item)
                <li class="food-item">
                    <div class="food-name">{{ $item['name_ja'] }}</div>
                    <div class="food-kcal">
                        @if (!is_null($item['energy_kcal']))
                        100gあたり {{ rtrim(rtrim(number_format($item['energy_kcal'], 2, '.', ''), '0'), '.') }}kcal
                        @else
                        カロリー情報なし
                        @endif
                    </div>

                    @if (!empty($item['badges']))
                    <div class="badge-list">
                        @foreach ($item['badges'] as $badge)
                        <span class="badge">{{ $badge }}</span>
                        @endforeach
                    </div>
                    @endif
                </li>
                @endforeach
            </ul>
            @else
            <div class="empty" style="margin-top: 16px;">まだ何も登録されていません</div>
            @endif
        </div>

        <div class="actions">
            <a href="/foods" class="link-btn">登録画面へ行く</a>

            <form method="POST" action="/logout">
                @csrf
                <button type="submit">ログアウト</button>
            </form>
        </div>
    </div>
</body>

</html>