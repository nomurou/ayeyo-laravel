<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>食材登録 | AYEYO Laravel</title>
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
        }

        .page {
            max-width: 980px;
            margin: 0 auto;
            padding: 32px 16px 64px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .title-wrap h1 {
            margin: 0;
            font-size: 32px;
        }

        .sub {
            margin-top: 8px;
            color: #78716c;
            font-size: 14px;
        }

        .top-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .link-btn,
        .logout-btn,
        .action-btn,
        .submit-btn,
        .cancel-btn {
            border: 1px solid #d6d3d1;
            background: #ffffff;
            color: #292524;
            border-radius: 12px;
            padding: 12px 16px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }

        .action-btn {
            padding: 10px 14px;
            font-size: 13px;
        }

        .logout-btn,
        .submit-btn {
            background: #292524;
            color: #ffffff;
            border-color: #292524;
        }

        .card {
            background: #fffaf2;
            border: 1px solid #e7e5e4;
            border-radius: 24px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .card h2 {
            margin: 0 0 12px;
            font-size: 20px;
        }

        .search-wrap {
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 16px 18px;
            border: 1px solid #d6d3d1;
            border-radius: 16px;
            font-size: 16px;
            background: #ffffff;
            color: #292524;
        }

        .search-input:focus {
            outline: none;
            border-color: #292524;
        }

        .candidates {
            margin-top: 14px;
            display: none;
        }

        .candidate-card {
            border: 1px solid #ece7e1;
            border-radius: 18px;
            background: #ffffff;
            padding: 16px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: flex-start;
        }

        .candidate-name {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        .candidate-kcal {
            font-size: 13px;
            color: #78716c;
            margin-top: 6px;
        }

        .candidate-actions {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
        }

        .empty-text {
            color: #78716c;
            font-size: 14px;
            margin-top: 12px;
        }

        .flash {
            margin-bottom: 16px;
            padding: 14px 16px;
            border-radius: 14px;
            font-size: 14px;
        }

        .flash.success {
            background: #ecfdf5;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .flash.error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .log-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .log-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid #ece7e1;
            background: #ffffff;
            margin-bottom: 10px;
        }

        .log-food-name {
            font-size: 16px;
            font-weight: 700;
        }

        .log-kcal {
            margin-top: 6px;
            font-size: 13px;
            color: #78716c;
        }

        .log-meta {
            font-size: 13px;
            color: #78716c;
            white-space: nowrap;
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

        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 1000;
            padding: 16px;
            align-items: center;
            justify-content: center;
        }

        .modal {
            width: 100%;
            max-width: 560px;
            max-height: calc(100vh - 48px);
            overflow-y: auto;
            background: #fffaf2;
            border-radius: 24px;
            padding: 24px;
            border: 1px solid #e7e5e4;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);
        }

        .modal-title {
            margin: 0;
            font-size: 24px;
        }

        .modal-sub {
            margin-top: 8px;
            color: #78716c;
            font-size: 14px;
        }

        .modal-food-name {
            margin-top: 12px;
            font-size: 20px;
            font-weight: 700;
            color: #292524;
        }

        .modal-note {
            margin-top: 10px;
            color: #6b6257;
            font-size: 13px;
            line-height: 1.7;
        }

        .detail-section {
            margin-top: 22px;
        }

        .detail-section h4 {
            margin: 0 0 12px;
            font-size: 16px;
        }

        .nutrient-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .nutrient-item {
            background: #ffffff;
            border: 1px solid #ece7e1;
            border-radius: 14px;
            padding: 12px 14px;
        }

        .nutrient-label {
            font-size: 13px;
            color: #78716c;
        }

        .nutrient-value {
            margin-top: 6px;
            font-size: 16px;
            font-weight: 700;
        }

        .modal-actions {
            margin-top: 24px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .hidden-form {
            display: none;
        }

        @media (max-width: 720px) {

            .candidate-card,
            .log-item {
                flex-direction: column;
            }

            .candidate-actions {
                width: 100%;
            }

            .candidate-actions .action-btn {
                flex: 1;
            }

            .nutrient-grid {
                grid-template-columns: 1fr;
            }

            .modal-actions {
                flex-direction: column;
            }

            .submit-btn,
            .cancel-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="page">
        <div class="topbar">
            <div class="title-wrap">
                <h1>食材登録</h1>
                <div class="sub">
                    {{ $user->display_name }} さん / 今日 ({{ $today }}) の摂取記録
                </div>
            </div>

            <div class="top-actions">
                <a href="/home" class="link-btn">ホーム</a>
                <form method="POST" action="/logout" style="margin: 0;">
                    @csrf
                    <button type="submit" class="logout-btn">ログアウト</button>
                </form>
            </div>
        </div>

        @if (session('success'))
        <div class="flash success">
            {{ session('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="flash error">
            入力内容を確認してください。
        </div>
        @endif

        <div class="card">
            <h2>食材を検索</h2>
            <div class="sub">食材名を入力すると候補が表示されます</div>

            <div class="search-wrap" style="margin-top: 16px;">
                <input
                    id="food-search-input"
                    class="search-input"
                    type="text"
                    placeholder="例: ごはん、鶏むね、卵"
                    autocomplete="off">

                <div id="candidates" class="candidates"></div>
                <div id="search-message" class="empty-text">文字を入力してください</div>
            </div>
        </div>

        <div class="card">
            <h2>今日の記録一覧</h2>

            @if ($todayItems->count() > 0)
            <ul class="log-list">
                @foreach ($todayItems as $item)
                <li class="log-item">
                    <div>
                        <div class="log-food-name">{{ $item['name_ja'] }}</div>
                        <div class="log-kcal">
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
                    </div>

                    <div class="log-meta">
                        登録時刻: {{ $item['registered_at'] }}
                    </div>
                </li>
                @endforeach
            </ul>
            @else
            <div class="empty-text">まだ何も登録されていません</div>
            @endif
        </div>
    </div>

    <div id="register-modal-backdrop" class="modal-backdrop">
        <div class="modal">
            <h3 class="modal-title">この食材を登録しますか？</h3>
            <div id="register-modal-food-name" class="modal-food-name"></div>
            <div id="register-modal-kcal" class="modal-sub"></div>

            <div id="register-modal-badges" class="badge-list"></div>

            <div class="modal-actions">
                <button type="button" id="register-cancel-button" class="cancel-btn">キャンセル</button>
                <button type="button" id="register-confirm-button" class="submit-btn">登録する</button>
            </div>
        </div>
    </div>

    <div id="detail-modal-backdrop" class="modal-backdrop">
        <div class="modal">
            <h3 class="modal-title">食材の詳細</h3>
            <div id="detail-modal-food-name" class="modal-food-name"></div>

            <div id="detail-modal-badges" class="badge-list"></div>

            <div class="modal-note">
                <div>この表示は食材100gあたりの栄養情報です。</div>
                <div>食材に含まれていない栄養素は表示していません。</div>
            </div>

            <div class="detail-section">
                <h4>栄養情報</h4>
                <div id="detail-modal-nutrients" class="nutrient-grid"></div>
            </div>

            <div class="modal-actions">
                <button type="button" id="detail-cancel-button" class="cancel-btn">閉じる</button>
                <button type="button" id="detail-register-button" class="submit-btn">この食材を登録</button>
            </div>
        </div>
    </div>

    <form id="register-form" class="hidden-form" method="POST" action="/daily-log-items">
        @csrf
        <input type="hidden" name="food_id" id="selected-food-id">
    </form>

    <script>
        const searchInput = document.getElementById('food-search-input');
        const candidates = document.getElementById('candidates');
        const searchMessage = document.getElementById('search-message');

        const registerModalBackdrop = document.getElementById('register-modal-backdrop');
        const registerModalFoodName = document.getElementById('register-modal-food-name');
        const registerModalKcal = document.getElementById('register-modal-kcal');
        const registerModalBadges = document.getElementById('register-modal-badges');
        const registerCancelButton = document.getElementById('register-cancel-button');
        const registerConfirmButton = document.getElementById('register-confirm-button');

        const detailModalBackdrop = document.getElementById('detail-modal-backdrop');
        const detailModalFoodName = document.getElementById('detail-modal-food-name');
        const detailModalBadges = document.getElementById('detail-modal-badges');
        const detailModalNutrients = document.getElementById('detail-modal-nutrients');
        const detailCancelButton = document.getElementById('detail-cancel-button');
        const detailRegisterButton = document.getElementById('detail-register-button');

        const selectedFoodIdInput = document.getElementById('selected-food-id');
        const registerForm = document.getElementById('register-form');

        let selectedFood = null;
        let debounceTimer = null;

        function escapeHtml(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function formatNumber(value) {
            const number = Number(value);

            if (Number.isNaN(number)) {
                return '-';
            }

            if (Number.isInteger(number)) {
                return String(number);
            }

            return number.toFixed(2).replace(/\.?0+$/, '');
        }

        function hideCandidates() {
            candidates.style.display = 'none';
            candidates.innerHTML = '';
        }

        function showMessage(text) {
            searchMessage.textContent = text;
            searchMessage.style.display = 'block';
        }

        function hideMessage() {
            searchMessage.style.display = 'none';
        }

        function renderBadges(badges) {
            if (!badges || badges.length === 0) {
                return '';
            }

            return badges.map((badge) => `<span class="badge">${escapeHtml(badge)}</span>`).join('');
        }

        function openRegisterModal(food) {
            selectedFood = food;
            selectedFoodIdInput.value = food.id;
            registerModalFoodName.textContent = food.name_ja;
            registerModalKcal.textContent = food.energy_kcal !== null ?
                `100gあたり ${formatNumber(food.energy_kcal)}kcal` :
                'カロリー情報なし';
            registerModalBadges.innerHTML = renderBadges(food.badges);
            registerModalBackdrop.style.display = 'flex';
        }

        function closeRegisterModal() {
            registerModalBackdrop.style.display = 'none';
        }

        function openDetailModal(food) {
            selectedFood = food;
            selectedFoodIdInput.value = food.id;
            detailModalFoodName.textContent = food.name_ja;
            detailModalBadges.innerHTML = renderBadges(food.badges);

            const nutrients = food.detail_nutrients || [];

            detailModalNutrients.innerHTML = nutrients.map((nutrient) => `
                <div class="nutrient-item">
                    <div class="nutrient-label">${escapeHtml(nutrient.label)}</div>
                    <div class="nutrient-value">${escapeHtml(nutrient.value)} ${escapeHtml(nutrient.unit)}</div>
                </div>
            `).join('');

            detailModalBackdrop.style.display = 'flex';
        }

        function closeDetailModal() {
            detailModalBackdrop.style.display = 'none';
        }

        function createCandidateCard(food) {
            return `
                <div class="candidate-card">
                    <div>
                        <p class="candidate-name">${escapeHtml(food.name_ja)}</p>
                        <div class="candidate-kcal">
                            ${food.energy_kcal !== null
                                ? `100gあたり ${formatNumber(food.energy_kcal)}kcal`
                                : 'カロリー情報なし'}
                        </div>
                        <div class="badge-list">
                            ${renderBadges(food.badges)}
                        </div>
                    </div>

                    <div class="candidate-actions">
                        <button
                            type="button"
                            class="action-btn detail-button"
                            data-food='${escapeHtml(JSON.stringify(food))}'
                        >
                            詳細
                        </button>
                        <button
                            type="button"
                            class="action-btn register-button"
                            data-food='${escapeHtml(JSON.stringify(food))}'
                        >
                            登録
                        </button>
                    </div>
                </div>
            `;
        }

        async function searchFoods(query) {
            try {
                const response = await fetch(`/api/foods?query=${encodeURIComponent(query)}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error('検索に失敗しました');
                }

                const data = await response.json();
                const foods = data.foods || [];

                if (foods.length === 0) {
                    hideCandidates();
                    showMessage('候補が見つかりませんでした');
                    return;
                }

                hideMessage();
                candidates.innerHTML = foods.map(createCandidateCard).join('');
                candidates.style.display = 'block';

                document.querySelectorAll('.detail-button').forEach((button) => {
                    button.addEventListener('click', () => {
                        const food = JSON.parse(button.dataset.food);
                        openDetailModal(food);
                    });
                });

                document.querySelectorAll('.register-button').forEach((button) => {
                    button.addEventListener('click', () => {
                        const food = JSON.parse(button.dataset.food);
                        openRegisterModal(food);
                    });
                });
            } catch (error) {
                hideCandidates();
                showMessage('検索中にエラーが発生しました');
            }
        }

        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim();

            clearTimeout(debounceTimer);

            if (query === '') {
                hideCandidates();
                showMessage('文字を入力してください');
                return;
            }

            showMessage('検索中...');
            hideCandidates();

            debounceTimer = setTimeout(() => {
                searchFoods(query);
            }, 250);
        });

        registerCancelButton.addEventListener('click', closeRegisterModal);
        detailCancelButton.addEventListener('click', closeDetailModal);

        registerModalBackdrop.addEventListener('click', (event) => {
            if (event.target === registerModalBackdrop) {
                closeRegisterModal();
            }
        });

        detailModalBackdrop.addEventListener('click', (event) => {
            if (event.target === detailModalBackdrop) {
                closeDetailModal();
            }
        });

        registerConfirmButton.addEventListener('click', () => {
            if (!selectedFood) {
                return;
            }

            registerForm.submit();
        });

        detailRegisterButton.addEventListener('click', () => {
            if (!selectedFood) {
                return;
            }

            registerForm.submit();
        });
    </script>
</body>

</html>