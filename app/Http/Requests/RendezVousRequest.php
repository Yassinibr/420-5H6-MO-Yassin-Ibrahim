<?php

namespace App\Http\Requests;

use App\Models\RendezVous;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation de la création et de la modification d'un rendez-vous.
 */
class RendezVousRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Pas encore d'authentification dans Laravel (chapitre 9).
        return true;
    }

    public function rules(): array
    {
        // En modification, la route contient le rendez-vous : on l'exclut de la vérification du créneau.
        $rendezVous = $this->route('rendezVous');

        return [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'heure' => ['required', 'date_format:H:i'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'coiffeuse_id' => [
                'required',
                'integer',
                'exists:coiffeuses,id',
                // US-01 : la coiffeuse ne doit pas déjà avoir un rendez-vous à cette date et cette heure.
                Rule::unique('rendez_vous')
                    ->where('date', $this->input('date'))
                    ->where('heure', $this->input('heure'))
                    ->ignore($rendezVous instanceof RendezVous ? $rendezVous->id : null),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'integer' => 'Le champ :attribute est invalide.',
            'exists' => 'Le champ :attribute choisi n\'existe pas.',
            'date.date_format' => 'La date doit avoir le format AAAA-MM-JJ.',
            'date.after_or_equal' => 'La date ne peut pas être dans le passé.',
            'heure.date_format' => 'L\'heure doit avoir le format HH:MM.',
            'coiffeuse_id.unique' => 'Cette coiffeuse a déjà un rendez-vous à cette date et cette heure.',
        ];
    }

    public function attributes(): array
    {
        return [
            'date' => 'date',
            'heure' => 'heure',
            'user_id' => 'client',
            'coiffeuse_id' => 'coiffeuse',
            'service_id' => 'service',
        ];
    }
}
