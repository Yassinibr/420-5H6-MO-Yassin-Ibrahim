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
        $rendezVous = $this->route('rendezVous');

        // Modification : la policy est vérifiée AVANT la validation (un autre compte reçoit 403).
        if ($rendezVous instanceof RendezVous) {
            return $this->user()->can('update', $rendezVous);
        }

        // Création : le middleware « auth » garantit déjà qu'une personne est connectée.
        return true;
    }

    public function rules(): array
    {
        // En modification, la route contient le rendez-vous : on l'exclut de la vérification du créneau.
        $rendezVous = $this->route('rendezVous');

        return [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'heure' => ['required', 'date_format:H:i'],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'coiffeuse_id' => [
                'required',
                'integer',
                'exists:coiffeuses,id',
                // US-01 : la coiffeuse ne doit pas déjà avoir un rendez-vous à cette date et cette heure.
                // whereDate compare seulement la date (MySQL et SQLite de test).
                Rule::unique('rendez_vous')
                    ->where(fn ($requete) => $requete->whereDate('date', (string) $this->input('date')))
                    ->where('heure', $this->input('heure'))
                    ->ignore($rendezVous instanceof RendezVous ? $rendezVous->id : null),
            ],
            // Photo d'inspiration facultative : image JPG, PNG ou WebP de 4 Mo au maximum.
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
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
            'coiffeuse_id.unique' => __('app.validation.creneau_pris'),
            'photo.file' => __('app.validation.photo_type'),
            'photo.image' => __('app.validation.photo_type'),
            'photo.mimes' => __('app.validation.photo_type'),
            'photo.max' => __('app.validation.photo_taille'),
            'photo.uploaded' => __('app.validation.photo_taille'),
        ];
    }

    public function attributes(): array
    {
        return [
            'date' => __('app.rdv.date'),
            'heure' => __('app.rdv.heure'),
            'coiffeuse_id' => __('app.rdv.coiffeuse'),
            'service_id' => __('app.rdv.service'),
            'photo' => __('app.photo.label'),
        ];
    }
}
