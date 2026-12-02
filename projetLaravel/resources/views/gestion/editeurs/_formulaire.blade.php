<div class="mb-3">
    <label for="nom" class="form-label">Nom</label>
    <input type="text" id="nom" name="nom" value="{{ old('nom', $editeur->nom) }}"
           class="form-control @error('nom') is-invalid @enderror" required maxlength="255">
    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="ville" class="form-label">Ville</label>
    <input type="text" id="ville" name="ville" value="{{ old('ville', $editeur->ville) }}"
           class="form-control @error('ville') is-invalid @enderror" maxlength="255">
    @error('ville') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="site_web" class="form-label">Site web</label>
    <input type="url" id="site_web" name="site_web" value="{{ old('site_web', $editeur->site_web) }}"
           class="form-control @error('site_web') is-invalid @enderror" maxlength="255">
    @error('site_web') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
