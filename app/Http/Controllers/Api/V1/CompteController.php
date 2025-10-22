<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListComptesRequest;
use App\Http\Requests\StoreCompteRequest;
use App\Http\Requests\UpdateCompteRequest;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\CompteResource;
use App\Http\Resources\CompteCollection;
use App\Models\Compte;
use App\Models\Client;
use App\Mail\CompteCreated;
use App\Exceptions\UpdateCompteException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Exceptions\CompteNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;

class CompteController extends Controller
{
    use \App\Traits\RestResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(ListComptesRequest $request)
    {
        $client = Client::findOrFail(auth()->id());
        $query = $client->comptes();

        // Filtrage par type
        if ($request->has('type')) {
            $query->where('typeCompte', $request->type);
        }

        // Filtrage par statut
        if ($request->has('statut')) {
            $query->where('statutCompte', $request->statut);
        }

        // Recherche par titulaire ou numéro
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titulaireCompte', 'ILIKE', "%{$search}%")
                  ->orWhere('numeroCompte', 'ILIKE', "%{$search}%");
            });
        }

        // Tri
        $sortField = $request->get('sort', 'dateCreation');
        $sortOrder = $request->get('order', 'desc');
        
        if (isset($request->getSortableFields()[$sortField])) {
            $query->orderBy($request->getSortableFields()[$sortField], $sortOrder);
        }

        // Pagination
        $perPage = $request->get('limit', 10);
        $comptes = $query->paginate($perPage);
            
        return $this->pagination(
            $comptes,
            'Liste des comptes récupérée avec succès'
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    /**
     * Create a new account with or without a new client.
     *
     * @param StoreCompteRequest $request
     * @return JsonResponse
     */
    public function store(StoreCompteRequest $request)
    {
        $validated = $request->validated();
        
        // Gérer le client
        $client = null;
        if (!empty($validated['client']['id'])) {
            $client = Client::findOrFail($validated['client']['id']);
        } else {
            // Générer mot de passe et code
            $password = Str::random(10);
            
            // Créer le client
            $client = Client::create([
                'titulaire' => $validated['client']['titulaire'],
                'nci' => $validated['client']['nci'],
                'email' => $validated['client']['email'],
                'telephone' => $validated['client']['telephone'],
                'password' => Hash::make($password)
            ]);
            
            // Envoyer email avec mot de passe
            Mail::to($client->email)->send(new CompteCreated($client, $password));
            
            // Envoyer SMS avec code
            // TODO: Implémenter l'envoi de SMS
        }
        
        // Créer le compte
        $compte = $client->comptes()->create([
            'numeroCompte' => 'C' . str_pad(mt_rand(1, 999999), 8, '0', STR_PAD_LEFT),
            'titulaireCompte' => $validated['client']['titulaire'],
            'typeCompte' => $validated['type'],
            'solde' => $validated['soldeInitial'],
            'statutCompte' => 'actif',
            'dateCreation' => now()
        ]);
        
        return $this->success(
            new CompteResource($compte),
            'Compte créé avec succès',
            201
        );
    }

    /**
     * Update the specified resource.
     *
     * @param UpdateCompteRequest $request
     * @param Compte $compte
     * @return JsonResponse
     */
    public function update(UpdateCompteRequest $request, Compte $compte)
    {
        $validated = $request->validated();

        DB::beginTransaction();
        try {
            // Mise à jour des informations du compte
            if (isset($validated['titulaire'])) {
                $compte->titulaireCompte = $validated['titulaire'];
            }

            // Mise à jour des informations du client
            if (!empty($validated['informationsClient'])) {
                $user = $compte->user;
                
                if (isset($validated['informationsClient']['email'])) {
                    $user->email = $validated['informationsClient']['email'];
                }
                
                if (isset($validated['informationsClient']['telephone'])) {
                    $user->telephone = $validated['informationsClient']['telephone'];
                }
                
                if (isset($validated['informationsClient']['nci'])) {
                    $user->nci = $validated['informationsClient']['nci'];
                }
                
                if (isset($validated['informationsClient']['password'])) {
                    $user->motDePass = Hash::make($validated['informationsClient']['password']);
                }
                
                $user->save();
            }

            $compte->save();
            DB::commit();

            return $this->success(
                new CompteResource($compte->fresh()),
                'Compte mis à jour avec succès'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \App\Exceptions\UpdateCompteException($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     * 
     * @param string $id
     * @return JsonResponse
     * @throws CompteNotFoundException
     */
    public function show(string $id)
    {
        // Le middleware ResolveResource s'occupe déjà de vérifier l'existence du compte
        $compte = Compte::where('id', $id)->first();
        
        if (!$compte) {
            throw new CompteNotFoundException($id);
        }

        // Vérification des permissions
        if (auth()->id() !== $compte->client_id) {
            throw new AuthorizationException('Vous n\'êtes pas autorisé à accéder à ce compte.');
        }

        return $this->success(
            new CompteResource($compte->load('client')),
            'Compte récupéré avec succès'
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Compte $compte)
    {
        $this->authorize('delete', $compte);
        
        $compte->delete();
        
        return $this->success(null, 'Compte supprimé avec succès');
    }
}
