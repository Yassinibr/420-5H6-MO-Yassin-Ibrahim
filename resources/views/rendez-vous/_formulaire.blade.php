{{-- Champs partagés par la création et la modification.
     old() remet la saisie après une validation refusée; sinon on affiche la valeur du rendez-vous. --}}

@if ($errors->any())
    <div class="erreurs">
        <strong>Le rendez-vous n'a pas été enregistré :</strong>
        <ul>
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

@csrf

<label for="date">Date</label>
<input type="date" id="date" name="date"
       value="{{ old('date', $rendezVous->date?->format('Y-m-d')) }}">
@error('date') <div class="erreur">{{ $message }}</div> @enderror

<label for="heure">Heure</label>
<input type="time" id="heure" name="heure"
       value="{{ old('heure', $rendezVous->heure ? $rendezVous->heureCourte() : '') }}">
@error('heure') <div class="erreur">{{ $message }}</div> @enderror

<label for="user_id">Client</label>
<select id="user_id" name="user_id">
    <option value="">-- Choisir --</option>
    @foreach ($clients as $client)
        <option value="{{ $client->id }}" @selected(old('user_id', $rendezVous->user_id) == $client->id)>
            {{ $client->nom }}, {{ $client->prenom }}
        </option>
    @endforeach
</select>
@error('user_id') <div class="erreur">{{ $message }}</div> @enderror

<label for="coiffeuse_id">Coiffeuse</label>
<select id="coiffeuse_id" name="coiffeuse_id">
    <option value="">-- Choisir --</option>
    @foreach ($coiffeuses as $coiffeuse)
        <option value="{{ $coiffeuse->id }}" @selected(old('coiffeuse_id', $rendezVous->coiffeuse_id) == $coiffeuse->id)>
            {{ $coiffeuse->nomComplet() }} ({{ $coiffeuse->specialite }})
        </option>
    @endforeach
</select>
@error('coiffeuse_id') <div class="erreur">{{ $message }}</div> @enderror

<label for="service_id">Service</label>
<select id="service_id" name="service_id">
    <option value="">-- Choisir --</option>
    @foreach ($services as $service)
        <option value="{{ $service->id }}" @selected(old('service_id', $rendezVous->service_id) == $service->id)>
            {{ $service->nom }} – {{ number_format($service->prix, 2, ',', ' ') }} $
        </option>
    @endforeach
</select>
@error('service_id') <div class="erreur">{{ $message }}</div> @enderror
