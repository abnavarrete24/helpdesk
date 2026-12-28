<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Priority extends Model
{
    // Eloquent buscaría "priorities"
    protected $table = 'priority';

    use HasFactory;

    // La tabla no tiene created_at ni updated_at
    public $timestamps = false;

    protected $fillable = ['name', 'response_time'];

    protected function casts(): array
    {
        return [
            'response_time' => 'integer',
        ];
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
