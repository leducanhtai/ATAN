<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttackLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'route',
        'method',
        'payload',
        'detection_reason',
        'detected_patterns',
        'severity',
        'sql_error',
        'is_successful',
    ];

    protected function casts(): array
    {
        return [
            'detected_patterns' => 'array',
            'is_successful' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
