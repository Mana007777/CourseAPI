<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'=> $this->id,
            'title'=> $this->title,
            'author'=> $this->author,
            'description'=> $this->description,
            'price'=> (float) $this->price,
            'thumbnail'=> $this->thumbnail ? url($this->thumbnail) : null,
            'category'=> $this->whenLoaded('category', fn() => new CategoryResource($this->category)),
            'created_at'=> $this->created_at?->toDateTimeString(),
        ];
    }
}
