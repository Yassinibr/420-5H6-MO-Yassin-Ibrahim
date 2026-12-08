<?php

namespace App\Http\Requests;

use App\Models\RendezVous;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Validator;

/**
 * Validation des écritures de l'API (création et modification).
 * Distincte de RendezVousRequest : les formulaires Blade gardent leurs propres règles.
 */
class RendezVousApiRequest extends FormRequest
{
    /**
     * Ordre des contrôles : auth:sanctum (401), puis cette policy (403), puis rules() (422).
     */
    public function authorize(): bool
    {
        if ($this->isMethod('post')) {
            return Gate::allows('create', RendezVous::class);
        }

        return Gate::allows('update', $this->route('rendezVous'));
    }

    public function rules(): array
    {
        // POST et PUT : tous les champs sont requis. PATCH : seulement les champs envoyés sont vérifiés.
        $presence = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'date' => [$presence, 'date_format:Y-m-d', 'after_or_equal:today'],
            'heure' => [$presence, 'date_format:H:i'],
            'coiffeuse_id' => [$presence, 'integer', 'exists:coiffeuses,id'],
            'service_id' => [$presence, 'integer', 'exists:services,id'],
        ];
    }

    /**
     * US-01 : après les règles, on vérifie que le créneau de la coiffeuse est libre.
     * Pour un PATCH, les champs absents reprennent la valeur actuelle du rendez-vous.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $actuel = $this->route('rendezVous');
                $actuel = $actuel instanceof RendezVous ? $actuel : null;

                $date = $this->input('date', $actuel?->date?->toDateString());
                $heure = $this->input('heure', $actuel?->heureCourte());
                $coiffeuse = $this->input('coiffeuse_id', $actuel?->coiffeuse_id);

                $pris = RendezVous::query()
                    ->where('coiffeuse_id', $coiffeuse)
                    ->whereDate('date', $date)
                    ->where('heure', $heure)
                    ->when($actuel, fn ($q) => $q->whereKeyNot($actuel->id))
                    ->exists();

                if ($pris) {
                    $validator->errors()->add('coiffeuse_id', __('app.validation.creneau_pris'));
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('app.validation.required'),
            'integer' => __('app.validation.integer'),
            'exists' => __('app.validation.exists'),
            'date.date_format' => __('app.validation.date_format'),
            'date.after_or_equal' => __('app.validation.date_passee'),
            'heure.date_format' => __('app.validation.heure_format'),
        ];
    }

    public function attributes(): array
    {
        return [
            'date' => __('app.rdv.date'),
            'heure' => __('app.rdv.heure'),
            'coiffeuse_id' => __('app.rdv.coiffeuse'),
            'service_id' => __('app.rdv.service'),
        ];
    }
}
