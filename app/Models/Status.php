<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    public $timestamps = false;

    // Eloquent buscaría "statuses"
    protected $table = 'status';

    use HasFactory;

    protected $fillable = ['name', 'color'];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
