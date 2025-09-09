<?php

namespace App\Models;

use App\Casts\ToLowerCase;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Space extends Model
{
    use HasFactory;
    
    public function owner(){
        return $this->belongsTo(User::class, 'creatorId');
    }

    public function posts(){
        return $this->hasMany(Post::class, 'spaceId')->with('poster');
    }

    protected $fillable = [
        'title',
        'slug',
        'creatorId',
        'photo'
    ];

    protected function casts(){
        return [
            'slug'=> ToLowerCase::class
        ];
    }
}
