<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttachmentMessage extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['ticket_message_id', 'file_path', 'file_type'];

    // Se llama ticketMessage() para que Laravel deduzca la columna ticket_message_id
    public function ticketMessage(): BelongsTo
    {
        return $this->belongsTo(TicketMessage::class);
    }
}
