<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'stage_name',
        'birthdate',
        'nationality',
        'position',
        'bio',
        'photo'
    ];

    public function favorites()
    {
        return $this->morphMany(Favorite::class, 'favoriteable');
    }

    public function isFavoritedBy($userId)
    {
        return $this->favorites()->where('user_id', $userId)->exists();
    }
}
