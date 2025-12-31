<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AboutResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'=> $this->id,
            'title'=> $this->title,
            'content'=> $this->content,
            'image'=> $this->image ? url($this->image) : null,
        ];
    }
}
