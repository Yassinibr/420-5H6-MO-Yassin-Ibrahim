{{-- Champs partagés par la création et la modification.
     old() remet la saisie après une validation refusée; sinon on affiche la valeur du rendez-vous.
     Le formulaire parent doit avoir enctype="multipart/form-data" pour envoyer la photo. --}}

@if ($errors->any())
    <div class="message message--erreur" role="alert">
        <strong>{{ __('app.rdv.erreurs_titre') }}</strong>
        <ul>
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

@csrf

<div class="champ">
    <label for="date">{{ ucfirst(__('app.rdv.date')) }}</label>
    <input type="date" id="date" name="date"
           value="{{ old('date', $rendezVous->date?->format('Y-m-d')) }}">
    @error('date') <div class="erreur">{{ $message }}</div> @enderror
</div>

<div class="champ">
    <label for="heure">{{ ucfirst(__('app.rdv.heure')) }}</label>
    <input type="time" id="heure" name="heure"
           value="{{ old('heure', $rendezVous->heure ? $rendezVous->heureCourte() : '') }}">
    @error('heure') <div class="erreur">{{ $message }}</div> @enderror
</div>

<div class="champ">
    <label for="user_id">{{ ucfirst(__('app.rdv.client')) }}</label>
    <select id="user_id" name="user_id">
        <option value="">{{ __('app.rdv.choisir') }}</option>
        @foreach ($clients as $client)
            <option value="{{ $client->id }}" @selected(old('user_id', $rendezVous->user_id) == $client->id)>
                {{ $client->nom }}, {{ $client->prenom }}
            </option>
        @endforeach
    </select>
    @error('user_id') <div class="erreur">{{ $message }}</div> @enderror
</div>

<div class="champ">
    <label for="coiffeuse_id">{{ ucfirst(__('app.rdv.coiffeuse')) }}</label>
    <select id="coiffeuse_id" name="coiffeuse_id">
        <option value="">{{ __('app.rdv.choisir') }}</option>
        @foreach ($coiffeuses as $coiffeuse)
            <option value="{{ $coiffeuse->id }}" @selected(old('coiffeuse_id', $rendezVous->coiffeuse_id) == $coiffeuse->id)>
                {{ $coiffeuse->nomComplet() }} ({{ $coiffeuse->specialite }})
            </option>
        @endforeach
    </select>
    @error('coiffeuse_id') <div class="erreur">{{ $message }}</div> @enderror
</div>

<div class="champ">
    <label for="service_id">{{ ucfirst(__('app.rdv.service')) }}</label>
    <select id="service_id" name="service_id">
        <option value="">{{ __('app.rdv.choisir') }}</option>
        @foreach ($services as $service)
            <option value="{{ $service->id }}" @selected(old('service_id', $rendezVous->service_id) == $service->id)>
                {{ $service->nom }} – {{ number_format($service->prix, 2, ',', ' ') }} $
            </option>
        @endforeach
    </select>
    @error('service_id') <div class="erreur">{{ $message }}</div> @enderror
</div>

<div class="champ champ--photo">
    <label for="photo">{{ __('app.photo.titre') }}</label>

    @if ($rendezVous->photo_inspiration)
        <div class="photo-actuelle">
            <img src="{{ route('rendez-vous.photo', $rendezVous) }}" alt="{{ __('app.photo.alt') }}">
            {{-- Bouton poubelle : il envoie le formulaire distinct « form-supprimer-photo » (voir edit.blade.php),
                 car un formulaire ne peut pas être placé à l'intérieur d'un autre. --}}
            <button type="submit" form="form-supprimer-photo" class="bouton bouton--poubelle"
                    title="{{ __('app.photo.supprimer') }}" aria-label="{{ __('app.photo.supprimer') }}">
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                    <path fill="currentColor" d="M9 3h6l1 2h4v2H4V5h4l1-2zm-3 6h12l-1 12H7L6 9zm4 2v8h2v-8h-2zm4 0v8h2v-8h-2z"/>
                </svg>
            </button>
        </div>
        <p class="aide">{{ __('app.photo.aide_remplacer') }}</p>
    @endif

    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
           aria-describedby="photo-aide">
    <p id="photo-aide" class="aide">{{ __('app.photo.aide') }}</p>
    @error('photo') <div class="erreur">{{ $message }}</div> @enderror
</div>
