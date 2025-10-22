<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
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
            'titulaire' => $this->titulaire,
            'nci' => $this->nci,
            'email' => $this->email,
            'telephone' => $this->telephone,
            'comptes' => CompteResource::collection($this->whenLoaded('comptes')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            '_links' => [
                'self' => ['href' => route('api.v1.profile')],
                'comptes' => ['href' => route('api.v1.comptes.index')]
            ]
        ];
    }
}
