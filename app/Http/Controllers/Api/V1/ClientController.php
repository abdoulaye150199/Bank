<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use App\Http\Requests\UpdateClientProfileRequest;
use App\Models\Client;

class ClientController extends Controller
{
    use \App\Traits\RestResponse;

    public function index()
    {
        $clients = Client::with('comptes')->paginate(10);
        
        return $this->success(
            ClientResource::collection($clients),
            'Liste des clients récupérée avec succès'
        );
    }

    public function profile()
    {
        $client = Client::with('comptes')->where('id', auth()->id())->first();
        
        return $this->success(
            new ClientResource($client),
            'Profil client récupéré avec succès'
        );
    }

    public function updateProfile(UpdateClientProfileRequest $request)
    {
        $client = Client::findOrFail(auth()->id());
        
        $validated = $request->validated();

        foreach ($validated as $key => $value) {
            $client->$key = $value;
        }
        
        $client->save();

        return $this->success(
            new ClientResource($client),
            'Profil mis à jour avec succès'
        );
    }
}
