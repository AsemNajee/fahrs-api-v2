<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;
use Storage;

class Media extends Model
{
    /** @use HasFactory<\Database\Factories\MediaFactory> */
    use HasFactory, SoftDeletes;

    public static function add(array $media, int $postId){
        $infos = [];
        foreach($media as $m){
            $url = Storage::disk('public')->putFile($m);
            $infos[] = [
                'name'=> $m->getClientOriginalName(),
                'size'=> $m->getSize(),
                'url'=> $url,
                'postId'=> $postId,
                'type'=> $m->getMimeType()
            ];
        }
        return Media::factory(count($media))->create(new Sequence(...$infos));
    }

    public function post() {
        return $this->belongsTo(Post::class, 'postId');
    }

    protected $fillable = [
        'name',
        'size',
        'url',
        'postId',
        'type'
    ];
}
