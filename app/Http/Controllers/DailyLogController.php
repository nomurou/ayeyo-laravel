<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use App\Models\DailyLogItem;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DailyLogController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $validated = $request->validate([
            'food_id' => ['required', 'integer', 'exists:foods,id'],
        ], [
            'food_id.required' => '食材を選択してください。',
            'food_id.integer' => 'food_id が不正です。',
            'food_id.exists' => '選択された食材が存在しません。',
        ]);

        $today = now()->toDateString();

        $dailyLog = DailyLog::firstOrCreate([
            'user_id' => Auth::id(),
            'log_date' => $today,
        ]);

        DailyLogItem::create([
            'daily_log_id' => $dailyLog->id,
            'food_id' => $validated['food_id'],
        ]);

        $food = Food::find($validated['food_id']);

        return redirect('/foods')->with('success', $food->name_ja . ' を登録しました。');
    }
}
