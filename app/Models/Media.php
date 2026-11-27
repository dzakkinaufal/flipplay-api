<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = ['title', 'type', 'genre'];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    // Query scope untuk pencarian judul
    public function scopeSearch($query, $keyword)
    {
        return $query->where('title', 'like', "%{$keyword}%");
    }
}
