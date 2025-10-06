<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class Project extends Model
{
    protected $fillable = [
        'name', 'priority', 'start_date', 'end_date', 'description', 'created_by',
    ];

    use HasFactory, AsSource;
}
