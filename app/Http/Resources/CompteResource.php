<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompteResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numeroCompte' => $this->numeroCompte,
            'titulaire' => $this->titulaireCompte,
            'type' => $this->typeCompte,
            'solde' => $this->solde,
            'devise' => 'FCFA',
            'dateCreation' => $this->dateCreation,
            'statut' => $this->statutCompte,
            'motifBlocage' => $this->when($this->statutCompte === 'bloque', $this->motifBlocage),
            'metadata' => [
                'derniereModification' => $this->updated_at,
                'version' => 1
            ]
        ];
    }
}
