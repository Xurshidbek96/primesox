<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'package' => $this->id,
            'user_id' => $this->package,
            'user_name' => $this->user->name,
            'user_email' => $this->user->email,
            'status' => $this->status,
            'traffic' => $this->plan->traffic,
            'name_ru' => $this->plan->name_ru,
            'created_at' => $this->created_at,
            'expire_date' => $this->expire_date,
        ];
    }
}
