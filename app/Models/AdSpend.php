<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdSpend extends Model
{
    protected $table = 'ad_spends';

    protected $fillable = ['on_date', 'platform', 'spend', 'clicks'];

    protected $casts = ['on_date' => 'date', 'spend' => 'decimal:2'];
}
