<div class="mb-3">
    <label for="prenom" class="form-label">Prénom</label>
    <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $auteur->prenom) }}"
           class="form-control @error('prenom') is-invalid @enderror">
    @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
    <input type="text" id="nom" name="nom" value="{{ old('nom', $auteur->nom) }}"
           class="form-control @error('nom') is-invalid @enderror" required>
    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="nationalite" class="form-label">Nationalité</label>
    <input type="text" id="nationalite" name="nationalite" value="{{ old('nationalite', $auteur->nationalite) }}"
           maxlength="100" class="form-control @error('nationalite') is-invalid @enderror">
    @error('nationalite') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="date_naissance" class="form-label">Date de naissance</label>
    <input type="date" id="date_naissance" name="date_naissance"
           value="{{ old('date_naissance', optional($auteur->date_naissance)->format('Y-m-d')) }}"
           max="{{ now()->format('Y-m-d') }}" class="form-control @error('date_naissance') is-invalid @enderror">
    @error('date_naissance') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="biographie" class="form-label">Biographie</label>
    <textarea id="biographie" name="biographie" rows="5"
              class="form-control @error('biographie') is-invalid @enderror">{{ old('biographie', $auteur->biographie) }}</textarea>
    @error('biographie') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
