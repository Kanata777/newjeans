<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Album
 * Merepresentasikan data album NewJeans
 * Berelasi dengan Song (hasMany)
 */
class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'release_date',
        'cover',
    ];

    /**
     * Relasi ke model Song
     * Satu album memiliki banyak lagu
     */
    public function songs()
    {
        return $this->hasMany(Song::class);
    }
    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favoriteable');
    }

    public function isFavoritedBy($userId)
    {
        return $this->favorites()->where('user_id', $userId)->exists();
    }
}
