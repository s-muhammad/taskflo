<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Goal extends Model
{
    public const SCOPE_MONTH = 'month';

    public const SCOPE_YEAR = 'year';

    protected $fillable = [
        'user_id',
        'title',
        'scope',
        'jalali_year',
        'jalali_month',
        'is_done',
        'completed_at',
    ];

    protected $casts = [
        'jalali_year' => 'integer',
        'jalali_month' => 'integer',
        'is_done' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
