<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCompteRequest extends FormRequest
{
 
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'in:cheque,epargne'],
            'soldeInitial' => ['required', 'numeric', 'min:10000'],
            'devise' => ['required', 'string', 'in:FCFA'],
            'client' => ['required', 'array'],
            'client.id' => ['nullable', 'exists:users,id'],
            'client.titulaire' => ['required', 'string', 'max:255'],
            'client.nci' => ['required', new \App\Rules\NciSenegalaisRule],
            'client.email' => ['required', 'email', Rule::unique('users', 'email')],
            'client.telephone' => ['required', new \App\Rules\TelephoneSenegalaisRule, Rule::unique('users', 'telephone')],
            'client.adresse' => ['required', 'string', 'max:255'],
        ];
    }


    public function messages(): array
    {
        return [
            'type.required' => 'Le type de compte est requis',
            'type.in' => 'Le type de compte doit être cheque ou epargne',
            'soldeInitial.required' => 'Le solde initial est requis',
            'soldeInitial.min' => 'Le solde initial doit être d\'au moins 10000 FCFA',
            'devise.required' => 'La devise est requise',
            'devise.in' => 'La devise doit être en FCFA',
            'client.required' => 'Les informations du client sont requises',
            'client.titulaire.required' => 'Le nom du titulaire est requis',
            'client.nci.required' => 'Le numéro NCI est requis',
            'client.email.required' => 'L\'email est requis',
            'client.email.email' => 'L\'email doit être une adresse valide',
            'client.email.unique' => 'Cet email est déjà utilisé',
            'client.telephone.required' => 'Le numéro de téléphone est requis',
            'client.telephone.unique' => 'Ce numéro de téléphone est déjà utilisé',
            'client.adresse.required' => 'L\'adresse est requise',
        ];
    }
}
