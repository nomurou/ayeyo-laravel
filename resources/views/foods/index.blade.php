<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>食材検索</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: sans-serif;
            background: #f7f1e8;
            color: #292524;
            margin: 0;
            padding: 40px 16px;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
        }

        h1 {
            margin-bottom: 8px;
        }

        p {
            color: #57534e;
        }

        form {
            display: flex;
            gap: 8px;
            margin: 24px 0;
        }

        input[type="text"] {
            flex: 1;
            padding: 12px 14px;
            border: 1px solid #d6d3d1;
            border-radius: 12px;
            font-size: 16px;
            background: #fffdf8;
        }

        button {
            padding: 12px 18px;
            border: 1px solid #d6d3d1;
            border-radius: 12px;
            background: white;
            cursor: pointer;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        li {
            background: #fffaf2;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            padding: 14px 16px;
            margin-bottom: 10px;
        }

        .empty {
            margin-top: 16px;
            color: #78716c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>食材検索</h1>
        <p>LaravelがHTMLを返す最小画面です</p>

        <form method="GET" action="/foods">
            <input
                type="text"
                name="query"
                value="{{ $query ?? '' }}"
                placeholder="食材を検索"
            >
            <button type="submit">検索</button>
        </form>

        @if($query)
            @if($foods->count() > 0)
                <ul>
                    @foreach($foods as $food)
                        <li>{{ $food->name_ja }}</li>
                    @endforeach
                </ul>
            @else
                <p class="empty">該当する食材がありません</p>
            @endif
        @else
            <p class="empty">検索ワードを入力してください</p>
        @endif
    </div>
</body>
</html>