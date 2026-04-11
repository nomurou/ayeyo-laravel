<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = $request->query('query');

            if (!$query) {
                return response()->json([
                    'foods' => []
                ]);
            }

            $foods = Food::where('name_ja', 'ILIKE', "%{$query}%")
                ->select('id', 'name_ja')
                ->limit(10)
                ->get();

            return response()->json([
                'foods' => $foods
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'サーバーエラー'
            ], 500);
        }
    }

    public function show(Request $request)
    {
        $query = $request->query('query');
        $foods = collect();

        if ($query) {
            $foods = Food::where('name_ja', 'ILIKE', "%{$query}%")
                ->select('id', 'name_ja')
                ->limit(10)
                ->get();
        }

        return view('foods.index', [
            'query' => $query,
            'foods' => $foods,
        ]);
    }
}
