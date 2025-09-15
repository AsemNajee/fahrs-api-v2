<?php

namespace App\Models;

use App\Casts\ToLowerCase;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Space extends Model
{
    use HasFactory, SoftDeletes;
    
    public function owner(){
        return $this->belongsTo(User::class, 'creatorId');
    }

    public function posts(){
        return $this->hasMany(Post::class, 'spaceId')->with('poster')->with('media');
    }

    public function admins(){
        return $this->belongsTo(User::class, 'adminId');
    }

    protected $fillable = [
        'title',
        'slug',
        'creatorId',
        // 'photo'
    ];

    protected function casts(){
        return [
            'slug'=> ToLowerCase::class
        ];
    }
}
