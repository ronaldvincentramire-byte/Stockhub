<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'course',
        'program',
        'year',
        'year_level',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
    public function scopeSearch($query, $term)
    {
        if (!$term) {
            return $query;
        }
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('email', 'like', "%{$term}%")
              ->orWhere('course', 'like', "%{$term}%")
              ->orWhere('year', 'like', "%{$term}%")
              ->orWhere('year_level', 'like', "%{$term}%");
        });
    }
}