<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * Format de l'EXEMPLE JSON de categories de l'enunciat.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'identificador' => $this->id,
            'nom' => $this->name,
            // Només apareix si s'ha carregat la relació (with / load)
            'users' => UserResource::collection($this->whenLoaded('users')),
            // Dades de category_user quan la categoria ve d'un usuari (null si no)
            'pivot' => [
                'description' => $this->pivot?->description,
                'status' => $this->pivot?->status,
                'priority' => $this->pivot?->priority,
            ],
        ];
    }
}
