<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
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
            'slug' => $this->slug,
            'description_ru' => $this->description_ru,
            'description_en' => $this->description_en,
            'except_ru' => $this->except_ru,
            'except_en' => $this->except_en,
            'status' => $this->status,
            'popular_category' => $this->popular_category,
            'popular_asist' => $this->popular_asist,
            'how_to_use' => $this->how_to_use,
            'photo' => $this->photo,
            'icon' => $this->icon,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'seo_keywords' => $this->seo_keywords,
            'seo_tag' => $this->seo_tag,
            'created_at' => $this->created_at,
            'sub_categories' => SubCategoryResource::collection($this->sub_categories),
        ];
    }
}
