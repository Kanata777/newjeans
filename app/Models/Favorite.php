<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Favorite
 * Menyimpan data favorit user (lagu & album)
 * Menggunakan polymorphic relationship
 */
class Favorite extends Model
{
    protected $fillable = [
        'user_id',
        'favoriteable_id',
        'favoriteable_type',
    ];

    public function favoriteable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
