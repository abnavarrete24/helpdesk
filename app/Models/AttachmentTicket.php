<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttachmentTicket extends Model
{
    use HasFactory;

    // Eloquent buscaría "attachment_tickets"
    protected $table = 'attachments_ticket';

    public $timestamps = false;

    protected $fillable = ['ticket_id', 'file_path', 'file_type'];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}
