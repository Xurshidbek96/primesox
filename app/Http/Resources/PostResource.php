<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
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
            'sub_category_id' => $this->sub_category->id,
            'sub_category_name_ru' => $this->sub_category->name_ru,
            'sub_category_name_en' => $this->sub_category->name_en,
            'location' => $this->location ,
            'title_ru' => $this->title_ru ,
            'title_en' => $this->title_en ,
            'slug' => $this->slug,
            'description_ru' => $this->description_ru,
            'description_en' => $this->description_en,
            'except_ru' => $this->except_ru,
            'except_en' => $this->except_en,
            'url_slug' => $this->url_slug ,
            'disable_comments' => $this->disable_comments,
            'featured' => $this->featured,
            'target_loacation' => $this->target_loacation,
            'status' => $this->status,
            'how_to_use' => $this->how_to_use,
            'photo' => $this->photo,
            'icon' => $this->icon,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'seo_keywords' => $this->seo_keywords,
            'seo_tag' => $this->seo_tag,
            'created_at' => $this->created_at,
        ];
    }
}
