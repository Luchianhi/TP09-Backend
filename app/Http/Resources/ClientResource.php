<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

// Formate les données et masque les champs sensibles (téléphone, adresse)
class ClientResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'full_name' => $this->first_name . ' ' . $this->last_name,
            'email' => $this->email,
            'orders' => OrderResource::collection($this->whenLoaded('orders')),
        ];
    }
}
