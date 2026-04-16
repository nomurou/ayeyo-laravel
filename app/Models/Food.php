<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $table = 'foods';

    public $timestamps = false;

    protected $fillable = [
        'name_ja',
    ];

    public function dailyLogItems()
    {
        return $this->hasMany(DailyLogItem::class, 'food_id');
    }
}
