<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiLog extends Model
{
    protected $fillable = [
        'client_id',
        'prompt_sent',
        'generated_message',
        'tokens_used',
    ];

    protected $casts = [
        'tokens_used' => 'integer',
    ];

    /**
     * Get the client that owns this AI log
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get total tokens used
     */
    public static function totalTokensUsed()
    {
        return static::sum('tokens_used');
    }

    /**
     * Get tokens used for a specific client
     */
    public static function tokensForClient($clientId)
    {
        return static::where('client_id', $clientId)->sum('tokens_used');
    }
}
