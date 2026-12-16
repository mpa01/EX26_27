<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * Format de l'EXEMPLE JSON index, show de l'enunciat.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'identificador' => $this->id,
            'nom' => $this->last_name . ' ' . $this->first_name,
            'email' => $this->email,
            'role' => $this->whenLoaded('role', fn () => $this->role->name),
            // Només apareix si s'ha carregat la relació (with / load)
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            // Dades de category_user quan l'usuari ve d'una categoria (null si no)
            'incidents' => [
                'description' => $this->pivot?->description,
                'status' => $this->pivot?->status,
                'priority' => $this->pivot?->priority,
            ],
        ];
    }
}
