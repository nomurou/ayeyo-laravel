<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyLogItem extends Model
{
    protected $table = 'daily_log_items';

    protected $fillable = [
        'daily_log_id',
        'food_id',
    ];

    public function dailyLog()
    {
        return $this->belongsTo(DailyLog::class, 'daily_log_id');
    }

    public function food()
    {
        return $this->belongsTo(Food::class, 'food_id');
    }
}
