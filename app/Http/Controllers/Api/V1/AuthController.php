<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterClientRequest;
use App\Models\Client;
use App\Http\Resources\ClientResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    use \App\Traits\RestResponse;

    public function register(RegisterClientRequest $request)
    {
        \Log::info('Register attempt', ['data' => $request->all()]);
        
        try {
            
            $code_auth = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            
            $client = \App\Models\Client::create([
                'titulaire' => $request->titulaire,
                'nci' => $request->nci,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'password' => Hash::make($request->password),
                'code_auth' => $code_auth
            ]);

            $token = $client->createToken('auth-token')->plainTextToken;

            return $this->success([
                'client' => new \App\Http\Resources\ClientResource($client),
                'token' => $token
            ], 'Client enregistré avec succès', 201);
        } catch (\Exception $e) {
            \Log::error('Register error', ['error' => $e->getMessage()]);
            return $this->error('Erreur lors de l\'enregistrement: ' . $e->getMessage(), null, 500);
        }
    }

    public function login(LoginRequest $request)
    {
        try {
            $client = Client::where('email', $request->email)->first();
            
            if (!$client || !Hash::check($request->password, $client->password)) {
                return $this->error('Identifiants incorrects', null, 401);
            }

            // Créer un nouveau token
            $token = $client->createToken('auth-token');

            return $this->success([
                'client' => new \App\Http\Resources\ClientResource($client),
                'token' => $token->plainTextToken,
                'token_type' => 'Bearer'
            ], 'Connexion réussie');
        } catch (\Exception $e) {
            \Log::error('Login error', ['error' => $e->getMessage()]);
            return $this->error('Erreur lors de la connexion: ' . $e->getMessage(), null, 500);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        
        return $this->success(null, 'Déconnexion réussie');
    }
}
