<form action="{{ $article->id ? route('shop.update', $article) : route('shop.store') }}" 
      method="POST" 
      class="vstack gap-2">
    @csrf
    
    @if($article->id)
        @method('PUT')
    @endif
    
    <div class="form-group">
        <label for="designation">Désignation *</label>
        <input type="text" class="form-control @error('designation') is-invalid @enderror" 
               name="designation" id="designation" 
               value="{{ old('designation', $article->designation) }}" required>
        @error('designation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label for="reference">Référence *</label>
        <input type="text" class="form-control @error('reference') is-invalid @enderror" 
               name="reference" id="reference"
               value="{{ old('reference', $article->reference) }}" required>
        @error('reference')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label for="description">Description</label>
        <textarea class="form-control @error('description') is-invalid @enderror" 
                  name="description" id="description">{{ old('description', $article->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label for="prix">Prix *</label>
        <input type="number" step="0.001" class="form-control @error('prix') is-invalid @enderror" 
               name="prix" id="prix" value="{{ old('prix', $article->prix) }}" required>
        @error('prix')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label for="qte_stock">Quantité en stock *</label>
        <input type="number" class="form-control @error('qte_stock') is-invalid @enderror" 
               name="qte_stock" id="qte_stock" value="{{ old('qte_stock', $article->qte_stock) }}" required>
        @error('qte_stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label for="categorie_id">Catégorie *</label>
        <select id="categorie_id" class="form-control @error('categorie_id') is-invalid @enderror" 
                name="categorie_id" required>
            <option value="">Choisir une catégorie</option>
            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}" 
                        {{ old('categorie_id', $article->categorie_id) == $categorie->id ? 'selected' : '' }}>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>
        @error('categorie_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label for="packs">Packs</label>
        @php
            $packsIds = $article->packs->pluck('id')->toArray();
        @endphp
        <select id="packs" class="form-control @error('packs') is-invalid @enderror" 
                name="packs[]" multiple>
            @foreach($packs as $pack)
                <option value="{{ $pack->id }}" 
                        {{ in_array($pack->id, old('packs', $packsIds)) ? 'selected' : '' }}>
                    {{ $pack->nom }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">Maintenez Ctrl pour sélectionner plusieurs</small>
        @error('packs')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <button class="btn btn-primary" type="submit">{{ $valeurSubmit }}</button>
</form>