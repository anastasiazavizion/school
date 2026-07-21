<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Teacher extends Model
{
    protected $fillable = ['name', 'age', 'phone', 'email', 'is_active'];
    public function languages() : BelongsToMany
    {
        return $this->belongsToMany(Language::class,'teacher_language');
    }
}
