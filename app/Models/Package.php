<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    public $fillable = ['title', 'lessons_count', 'price', 'currency', 'is_active'];
}
