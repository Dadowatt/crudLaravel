@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-header">
    Nom: {{$produit->nom}}
  </div>
  <div class="card-body">
    <h5 class="card-title">Prix: {{$produit->prix}}</h5>
    <p class="card-text">Description: {{$produit->description}}</p>
    <p class="card-text">Quantité: {{$produit->quantité}}</p>
    <p class="card-text">Catégorie: {{$produit->categorie->nom}}</p>
    <a href="{{ route('produits.index') }}" class="btn btn-primary">Retours</a>
  </div>
</div>
@endsection