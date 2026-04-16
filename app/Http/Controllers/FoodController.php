<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\DailyLog;
use App\Support\FoodNutritionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

        try {
            $query = trim((string) $request->query('query', ''));

            if ($query === '') {
                return response()->json([
                    'foods' => [],
                ]);
            }

            $nutritionService = new FoodNutritionService();

            $foods = Food::where('name_ja', 'ILIKE', "%{$query}%")
                ->select($nutritionService->searchableColumns())
                ->limit(10)
                ->get()
                ->map(fn($food) => $nutritionService->present($food))
                ->values();

            return response()->json([
                'foods' => $foods,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'サーバーエラー',
            ], 500);
        }
    }

    public function show(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $today = now()->toDateString();
        $nutritionService = new FoodNutritionService();

        $dailyLog = DailyLog::with(['items.food'])
            ->where('user_id', Auth::id())
            ->whereDate('log_date', $today)
            ->first();

        $todayItems = collect();

        if ($dailyLog) {
            $todayItems = $dailyLog->items->map(function ($item) use ($nutritionService) {
                $food = $item->food;

                return [
                    'item_id' => $item->id,
                    'name_ja' => $food?->name_ja ?? '食材名不明',
                    'energy_kcal' => $food ? $nutritionService->summary($food)['energy_kcal'] : null,
                    'badges' => $food ? $nutritionService->badges($food) : [],
                    'registered_at' => optional($item->created_at)->format('H:i:s') ?? '-',
                ];
            });
        }

        return view('foods.index', [
            'todayItems' => $todayItems,
            'today' => $today,
            'user' => Auth::user(),
        ]);
    }
}
