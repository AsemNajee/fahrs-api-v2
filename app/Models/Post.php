<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    public function media(){
        return $this->hasMany(Media::class);
    }

    public function poster(){
        return $this->belongsTo(User::class, 'posterId');
    }

    public function space(){
        return $this->belongsTo(Space::class, 'spaceId');
    }

    protected $fillable = [
        'title',
        'content',
        'posterId'
    ];
}
