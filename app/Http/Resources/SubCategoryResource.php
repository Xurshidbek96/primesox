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
            'slug' => $this->slug,
            'body_ru' => $this->body_ru,
            'body_en' => $this->body_en,
            'except_ru' => $this->except_ru,
            'except_en' => $this->except_en,
            'url_slug' => $this->url_slug ,
            'disable_comments' => $this->disable_comments,
            'featured' => $this->featured,
            'status' => $this->status,
            'how_to_use' => $this->how_to_use,
            'photo' => $this->photo,
            'icon' => $this->icon,
            'seo_title' => $this->seo_title,
            'seo_description' => $this->seo_description,
            'seo_keywords' => $this->seo_keywords,
            'seo_tag' => $this->seo_tag,
            'name_ru' => $this->name_ru ,
            'name_en' => $this->name_en ,
            'title_ru' => $this->title_ru ,
            'title_en' => $this->title_en ,
            'description_ru' => $this->description_ru,
            'description_en' => $this->description_en,
            'check_list' => $this->check_list ,
            'imageProduct' => $this->imageProduct ,
            'created_at' => $this->created_at,
        ];
    }
}
