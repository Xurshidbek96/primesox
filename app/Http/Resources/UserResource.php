<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'surname' => $this->surname,
            'telegram' => $this->telegram,
            'role' => $this->role[0]->name,
            'status' => $this->status,
            'balance' => $this->balance,
            'refs' => $this->refs,
            'email' => $this->email,
            'api_key' => $this->api_key,
            'gender' => $this->gender,
            'created_at' => $this->created_at,
        ];
    }
}
