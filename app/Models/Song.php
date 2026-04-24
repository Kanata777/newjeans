<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'album_id',
        'title',
        'duration',
        'track_number',
        'cover',
    ];

    public function album()
    {
        return $this->belongsTo(Album::class);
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
