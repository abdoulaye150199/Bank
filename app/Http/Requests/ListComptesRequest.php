<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListComptesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['sometimes', 'string', 'in:courant,epargne'],
            'statut' => ['sometimes', 'string', 'in:actif,bloque,ferme'],
            'search' => ['sometimes', 'string', 'max:255'],
            'sort' => ['sometimes', 'string', 'in:dateCreation,solde,titulaire'],
            'order' => ['sometimes', 'string', 'in:asc,desc'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:100']
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.in' => 'Le type de compte doit être soit "courant" soit "epargne"',
            'statut.in' => 'Le statut du compte doit être "actif", "bloque" ou "ferme"',
            'search.max' => 'Le terme de recherche ne doit pas dépasser 255 caractères',
            'sort.in' => 'Le champ de tri doit être "dateCreation", "solde" ou "titulaire"',
            'order.in' => 'L\'ordre de tri doit être "asc" ou "desc"',
            'limit.integer' => 'La limite doit être un nombre entier',
            'limit.min' => 'La limite doit être au moins 1',
            'limit.max' => 'La limite ne peut pas dépasser 100'
        ];
    }
}
