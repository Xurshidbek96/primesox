<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CouponResource extends JsonResource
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
            'plan_id' => $this->plan->id,
            'plan_name_ru' => $this->plan->name_ru,
            'plan_name_en' => $this->plan->name_en,
            'name_ru' => $this->name_ru,
            'name_en' => $this->name_en,
            'discount' => $this->discount,
        ];
    }
}
