<?php

namespace App\Support;

use App\Models\Food;

class FoodNutritionService
{
    /**
     * foodsテーブルの栄養列定義
     */
    public function nutrientDefinitions(): array
    {
        return [
            'energy_kcal'   => ['label' => 'エネルギー', 'unit' => 'kcal', 'threshold' => null],
            'protein_g'     => ['label' => 'たんぱく質', 'unit' => 'g',    'threshold' => 18],
            'fat_g'         => ['label' => '脂質',       'unit' => 'g',    'threshold' => null],
            'fiber_g'       => ['label' => '食物繊維',   'unit' => 'g',    'threshold' => 3],
            'carb_g'        => ['label' => '炭水化物',   'unit' => 'g',    'threshold' => null],
            'potassium_mg'  => ['label' => 'カリウム',   'unit' => 'mg',   'threshold' => 370],
            'calcium_mg'    => ['label' => 'カルシウム', 'unit' => 'mg',   'threshold' => 60],
            'magnesium_mg'  => ['label' => 'マグネシウム', 'unit' => 'mg', 'threshold' => 38],
            'iron_mg'       => ['label' => '鉄',         'unit' => 'mg',   'threshold' => 1.6],
            'zinc_mg'       => ['label' => '亜鉛',       'unit' => 'mg',   'threshold' => 1.5],
            'vitamin_a_ug'  => ['label' => 'ビタミンA',  'unit' => 'μg',   'threshold' => 33],
            'vitamin_d_ug'  => ['label' => 'ビタミンD',  'unit' => 'μg',   'threshold' => 0.3],
            'vitamin_b1_mg' => ['label' => 'ビタミンB1', 'unit' => 'mg',   'threshold' => 0.13],
            'vitamin_b2_mg' => ['label' => 'ビタミンB2', 'unit' => 'mg',   'threshold' => 0.18],
            'vitamin_c_mg'  => ['label' => 'ビタミンC',  'unit' => 'mg',   'threshold' => 4],
            'salt_g'        => ['label' => '食塩相当量', 'unit' => 'g',    'threshold' => null],
        ];
    }

    /**
     * バッジ候補にする栄養素カラム
     */
    public function badgeColumns(): array
    {
        return [
            'protein_g',
            'fiber_g',
            'potassium_mg',
            'calcium_mg',
            'magnesium_mg',
            'iron_mg',
            'zinc_mg',
            'vitamin_a_ug',
            'vitamin_d_ug',
            'vitamin_b1_mg',
            'vitamin_b2_mg',
            'vitamin_c_mg',
        ];
    }

    /**
     * food一覧APIで取得するカラム
     */
    public function searchableColumns(): array
    {
        return array_merge(['id', 'name_ja'], array_keys($this->nutrientDefinitions()));
    }

    /**
     * 検索結果カード / 一覧用の軽い表示情報
     */
    public function summary(Food|array $food): array
    {
        return [
            'id' => (int) $this->value($food, 'id'),
            'name_ja' => (string) $this->value($food, 'name_ja'),
            'energy_kcal' => $this->numericOrNull($food, 'energy_kcal'),
            'badges' => $this->badges($food),
        ];
    }

    /**
     * 詳細モーダル用の栄養一覧
     * 0以下 / null は表示しない
     */
    public function detailNutrients(Food|array $food): array
    {
        $definitions = $this->nutrientDefinitions();
        $rows = [];

        foreach ($definitions as $column => $meta) {
            $value = $this->numericOrNull($food, $column);

            if ($value === null || $value <= 0) {
                continue;
            }

            $rows[] = [
                'key' => $column,
                'label' => $meta['label'],
                'value' => $this->formatNumber($value),
                'unit' => $meta['unit'],
            ];
        }

        return $rows;
    }

    /**
     * バッジ生成
     * p75以上を候補、0除外、強い順に最大3件
     */
    public function badges(Food|array $food): array
    {
        $definitions = $this->nutrientDefinitions();
        $candidates = [];

        foreach ($this->badgeColumns() as $column) {
            $value = $this->numericOrNull($food, $column);
            $threshold = $definitions[$column]['threshold'] ?? null;

            if ($value === null || $value <= 0 || $threshold === null) {
                continue;
            }

            if ($value < $threshold) {
                continue;
            }

            $score = $value / $threshold;

            $candidates[] = [
                'label' => $definitions[$column]['label'],
                'score' => $score,
                'value' => $value,
            ];
        }

        usort($candidates, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return array_map(
            fn($item) => $item['label'],
            array_slice($candidates, 0, 3)
        );
    }

    /**
     * APIレスポンス / Blade用にまとめる
     */
    public function present(Food|array $food): array
    {
        return [
            'id' => (int) $this->value($food, 'id'),
            'name_ja' => (string) $this->value($food, 'name_ja'),
            'energy_kcal' => $this->numericOrNull($food, 'energy_kcal'),
            'badges' => $this->badges($food),
            'detail_nutrients' => $this->detailNutrients($food),
        ];
    }

    private function value(Food|array $food, string $key): mixed
    {
        if (is_array($food)) {
            return $food[$key] ?? null;
        }

        return $food->{$key} ?? null;
    }

    private function numericOrNull(Food|array $food, string $key): ?float
    {
        $value = $this->value($food, $key);

        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }

    private function formatNumber(float $value): string
    {
        if (floor($value) == $value) {
            return (string) (int) $value;
        }

        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }
}
