@extends('base')
@section('titre', $article->designation)
@section('contenu')
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Catalogue</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $article->designation }}</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h1 class="card-title h2">{{ $article->designation }}</h1>
                <div class="btn-group">
                    <!-- BOUTON MODIFIER CORRIGÉ -->
                    <a href="{{ route('shop.edit', ['article' => $article->id]) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <p class="mb-2">
                        <strong><i class="bi bi-upc"></i> Référence :</strong>
                        <span class="badge bg-secondary">{{ $article->reference }}</span>
                    </p>
                    
                    @if($article->categorie)
                        <p class="mb-2">
                            <strong><i class="bi bi-tag"></i> Catégorie :</strong>
                            {{ $article->categorie->nom }}
                        </p>
                    @endif
                </div>
                
                <div class="col-md-6">
                    <div class="alert alert-primary">
                        <h5 class="alert-heading">Prix</h5>
                        <p class="mb-1">Net : <strong>{{ number_format($article->prix, 2) }} DNT</strong></p>
                        <p class="mb-0">TTC : <strong>{{ number_format($article->prix * 1.19, 2) }} DNT</strong></p>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h5 class="mb-3"><i class="bi bi-card-text"></i> Description</h5>
                <div class="p-3 bg-light rounded">
                    {{ $article->description ?: 'Aucune description disponible.' }}
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">
                                <i class="bi bi-box"></i> Stock disponible
                            </h6>
                            <h4 class="card-title">{{ $article->qte_stock }} unités</h4>
                        </div>
                    </div>
                </div>
                
                @if($article->packs->isNotEmpty())
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-subtitle mb-2 text-muted">
                                    <i class="bi bi-collection"></i> Packs disponibles
                                </h6>
                                @foreach($article->packs as $pack)
                                    <span class="badge bg-info">{{ $pack->nom }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Retour au catalogue
            </a>
            
            <form action="{{ route('shop.destroy', $article) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" 
                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </form>
        </div>
    </div>
@endsection