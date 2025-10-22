<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('compte'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulaire' => ['sometimes', 'string', 'max:255'],
            'informationsClient' => ['sometimes', 'array'],
            'informationsClient.telephone' => [
                'sometimes',
                'string',
                new \App\Rules\TelephoneSenegalaisRule,
                'unique:users,telephone,' . $this->compte->user_id
            ],
            'informationsClient.email' => [
                'sometimes',
                'email',
                'unique:users,email,' . $this->compte->user_id
            ],
            'informationsClient.password' => ['sometimes', 'string', 'min:8'],
            'informationsClient.nci' => [
                'sometimes',
                new \App\Rules\NciSenegalaisRule,
                'unique:users,nci,' . $this->compte->user_id
            ]
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titulaire.string' => 'Le nom du titulaire doit être une chaîne de caractères',
            'titulaire.max' => 'Le nom du titulaire ne doit pas dépasser 255 caractères',
            'informationsClient.array' => 'Les informations client doivent être un tableau',
            'informationsClient.email.email' => 'L\'adresse email doit être valide',
            'informationsClient.email.unique' => 'Cette adresse email est déjà utilisée',
            'informationsClient.password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->empty()) {
                $validator->errors()->add('fields', 'Au moins un champ doit être modifié');
            }
        });
    }

    /**
     * Check if the request is empty (no fields to update).
     *
     * @return bool
     */
    private function empty(): bool
    {
        $fields = array_filter($this->all());
        return empty($fields);
    }
}
