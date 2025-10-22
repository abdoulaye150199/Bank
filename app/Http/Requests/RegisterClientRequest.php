<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterClientRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\Valida
     tionRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulaire' => ['required', 'string', 'max:255'],
            'nci' => ['required', 'string', new \App\Rules\NciSenegalaisRule],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:clients'],
            'telephone' => ['required', 'string', new \App\Rules\TelephoneSenegalaisRule, 'unique:clients'],
            'password' => ['required', 'string', 'min:8', 'confirmed']
        ];
    }
}
