<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    // La tabla no tiene created_at ni updated_at
    public $timestamps = false;

    use HasFactory;

    protected $fillable = ['title', 'description'];
}
