<div class="mb-3">
    <label for="titre" class="form-label">Titre</label>
    <input type="text" id="titre" name="titre" value="{{ old('titre', $livre->titre) }}"
           class="form-control @error('titre') is-invalid @enderror" required>
    @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="auteur_id" class="form-label">Auteur</label>
    <select id="auteur_id" name="auteur_id" class="form-select @error('auteur_id') is-invalid @enderror" required>
        <option value="">Choisir un auteur</option>
        @foreach($auteurs as $auteur)
            <option value="{{ $auteur->id }}" @selected(old('auteur_id', $livre->auteur_id) == $auteur->id)>
                {{ $auteur->nom_complet }}
            </option>
        @endforeach
    </select>
    @error('auteur_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="editeur_id" class="form-label">Éditeur</label>
    <select id="editeur_id" name="editeur_id" class="form-select @error('editeur_id') is-invalid @enderror">
        <option value="">Non renseigné</option>
        @foreach($editeurs as $editeur)
            <option value="{{ $editeur->id }}" @selected(old('editeur_id', $livre->editeur_id) == $editeur->id)>
                {{ $editeur->nom }}
            </option>
        @endforeach
    </select>
    @error('editeur_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <a href="{{ route('gestion.editeurs.create') }}" class="small">Créer un éditeur</a>
</div>

<div class="mb-3">
    <label for="categorie_id" class="form-label">Catégorie</label>
    <select id="categorie_id" name="categorie_id" class="form-select @error('categorie_id') is-invalid @enderror" required>
        <option value="">Choisir une catégorie</option>
        @foreach($categories as $categorie)
            <option value="{{ $categorie->id }}" @selected(old('categorie_id', $livre->categorie_id) == $categorie->id)>
                {{ $categorie->nom }}
            </option>
        @endforeach
    </select>
    @error('categorie_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="annee" class="form-label">Année de publication</label>
    <input type="number" id="annee" name="annee" value="{{ old('annee', $livre->annee) }}"
           class="form-control @error('annee') is-invalid @enderror">
    @error('annee') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="nb_pages" class="form-label">Nombre de pages</label>
    <input type="number" id="nb_pages" name="nb_pages" value="{{ old('nb_pages', $livre->nb_pages) }}"
           class="form-control @error('nb_pages') is-invalid @enderror">
    @error('nb_pages') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="isbn" class="form-label">ISBN</label>
    <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $livre->isbn) }}"
           class="form-control @error('isbn') is-invalid @enderror">
    @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="couverture" class="form-label">Photo / affiche du livre</label>
    <input type="url" id="couverture" name="couverture" value="{{ old('couverture', $livre->couverture) }}"
           placeholder="https://…/affiche.jpg"
           class="form-control @error('couverture') is-invalid @enderror">
    @error('couverture') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="resume" class="form-label">Résumé</label>
    <textarea id="resume" name="resume" rows="4"
              class="form-control @error('resume') is-invalid @enderror">{{ old('resume', $livre->resume) }}</textarea>
    @error('resume') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-check mb-3">
    <input type="checkbox" id="disponible" name="disponible" value="1"
           class="form-check-input" @checked(old('disponible', $livre->exists ? $livre->disponible : true))>
    <label for="disponible" class="form-check-label">Disponible</label>
</div>
