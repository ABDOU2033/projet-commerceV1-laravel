@extends('base')
@section('titre', 'Création d\'un article')
@section('contenu')
    @include('shop._form', ['valeurSubmit' => 'Créer'])
@endsection