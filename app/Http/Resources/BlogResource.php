<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title_ru' => $this->title_ru,
            'title_en' => $this->title_en,
            'link' => $this->link,
            'file' => $this->file,
            'duration_file' => $this->duration_file,
            'size_file' => $this->size_file,
            'created_at' => $this->created_at->format('d.m.Y'),
        ];
    }
}
