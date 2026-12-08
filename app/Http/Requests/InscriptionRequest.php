<?php

namespace App\Http\Requests;

use App\Rules\Recaptcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class InscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'prenom' => ['required', 'string', 'max:45'],
            'nom' => ['required', 'string', 'max:45'],
            // « confirmed » exige un champ email_confirmation identique.
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email', 'confirmed'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            // « bail » : si la case n'est pas cochée (réponse absente), Google n'est pas appelé.
            'g-recaptcha-response' => ['bail', 'required', new Recaptcha($this->ip())],
        ];
    }

    /**
     * Le courriel est enregistré en minuscules, sans espaces autour.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
    }

    public function messages(): array
    {
        return [
            'required' => __('app.validation.required'),
            'max' => __('app.auth.trop_long'),
            'email.email' => __('app.auth.courriel_invalide'),
            'email.unique' => __('app.auth.courriel_utilise'),
            'email.confirmed' => __('app.auth.courriel_confirmation_erreur'),
            'password.confirmed' => __('app.auth.mdp_confirmation'),
            'password.min' => __('app.auth.mdp_regles'),
            'password.letters' => __('app.auth.mdp_regles'),
            'password.numbers' => __('app.auth.mdp_regles'),
            'g-recaptcha-response.required' => __('app.auth.recaptcha_invalide'),
        ];
    }

    public function attributes(): array
    {
        return [
            'prenom' => __('app.auth.prenom'),
            'nom' => __('app.auth.nom'),
            'email' => __('app.auth.courriel'),
            'password' => __('app.auth.mot_de_passe'),
            'g-recaptcha-response' => 'reCAPTCHA',
        ];
    }
}
