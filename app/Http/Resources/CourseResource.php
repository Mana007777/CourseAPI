<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'description'    => $this->description,
            'price'          => (float) $this->price,
            'discounted_price'=> $this->discounted_price ? (float)$this->discounted_price : null,
            'thumbnail'      => $this->thumbnail ? url($this->thumbnail) : null,
            'level'          => $this->level,
            'language'       => $this->language,
            'category'       => $this->whenLoaded('category', fn() => new CategoryResource($this->category)),
            'instructor'     => [
                'id' => $this->instructor?->id,
                'name' => $this->instructor?->name,
            ],
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
