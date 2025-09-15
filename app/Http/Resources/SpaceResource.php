<?php

namespace App\Http\Resources;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SpaceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title'=> $this->title,
            'slug'=> $this->slug,
            'photo' => $this->photo,
            'creatorId' => $this->when($this->creatorId === Auth::id(), $this->creatorId)
        ];
    }
}
