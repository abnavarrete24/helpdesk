<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketLog extends Model
{
    use HasFactory;

    protected $table = 'logs';

    // La tabla solo tiene created_at: el registro no se edita
    const UPDATED_AT = null;

    public $timestamps = false;

    protected $fillable = ['ticket_id', 'action', 'user_id', 'created_at'];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    // Quien hizo la acción
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
