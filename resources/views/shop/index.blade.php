@extends('base')
@section('titre', 'Catalogue des articles')
@section('contenu')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-grid"></i> Catalogue</h1>
        <a href="{{ route('shop.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Ajouter un article
        </a>
    </div>

    @if($articles->isEmpty())
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle"></i> Aucun article disponible.
        </div>
    @else
        <div class="row">
            @foreach($articles as $article)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">{{ $article->designation }}</h5>
                                <span class="badge bg-primary rounded-pill">
                                    {{ $prixFormatter->formatNet($article->prix) }}
                                </span>
                            </div>
                            
                            <p class="card-text text-muted small mb-2">
                                <i class="bi bi-upc"></i> {{ $article->reference }}
                            </p>
                            
                            @if($article->categorie)
                                <p class="mb-2">
                                    <span class="badge bg-info">
                                        <i class="bi bi-tag"></i> {{ $article->categorie->nom }}
                                    </span>
                                </p>
                            @endif
                            
                            <p class="card-text">
                                <small>Prix TTC : {{ $prixFormatter->formatAvecTVA($article->prix) }}</small>
                            </p>
                            
                            @if($article->packs->isNotEmpty())
                                <div class="mb-3">
                                    <small class="d-block mb-1">Disponible dans :</small>
                                    @foreach($article->packs as $pack)
                                        <span class="badge bg-secondary">{{ $pack->nom }}</span>
                                    @endforeach
                                </div>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('shop.show', ['article' => $article->id, 'slug' => $article->slug]) }}" 
                                       class="btn btn-outline-primary">
                                        <i class="bi bi-eye"></i> Détails
                                    </a>
                                    <!-- CORRECTION DU BOUTON MODIFIER -->
                                    <a href="{{ route('shop.edit', ['article' => $article]) }}" 
                                       class="btn btn-outline-warning">
                                        <i class="bi bi-pencil"></i> Modifier
                                    </a>
                                </div>
                                
                                <form action="{{ route('shop.destroy', $article) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <small class="text-muted">
                                <i class="bi bi-box"></i> Stock : {{ $article->qte_stock }} unités
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $articles->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection