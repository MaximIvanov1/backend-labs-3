<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Додайте цей імпорт
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory; // Додайте цей рядок всередині класу

    protected $fillable = ['title', 'author', 'description', 'year'];
}
