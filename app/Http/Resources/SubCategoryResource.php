<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubCategoryResource extends JsonResource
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
            'category_id' => $this->category->id,
            'name_ru' => $this->name_ru ,
            'name_en' => $this->name_en ,
            'title_ru' => $this->title_ru ,
            'title_en' => $this->title_en ,
            'description_ru' => $this->description_ru,
            'description_en' => $this->description_en,
            'disable_comments' => $this->disable_comments,
            'featured' => $this->featured,
            'status' => $this->status,
            'photo' => $this->photo,
            'icon' => $this->icon,
            'created_at' => $this->created_at,
            'posts' => PostResource::collection($this->posts),
        ];
    }
}
