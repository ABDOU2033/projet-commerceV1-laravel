@extends('base')
@section('titre', 'Modifier l\'article: ' . $article->designation)
@section('contenu')
    @include('shop._form', ['valeurSubmit' => 'Modifier'])
@endsection