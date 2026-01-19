<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pack extends Model
{
    protected $fillable = ['nom', 'prix'];
    
    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class);
    }
}