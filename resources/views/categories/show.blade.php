@extends('layouts.app')
@section('content')
<div class="card">
  <div class="card-header">
    {{$categorie->nom}}
  </div>
  <div class="card-body">
    <p class="card-text">{{$categorie->description}}</p>
    <ul>
        @foreach ($categorie->produits as $produit)
        <li>{{ $produit->nom }}</li>
        @endforeach
    </ul>
    <a href="{{ route('categories.index') }}" class="btn btn-primary">retour</a>
  </div>
</div>
@endsection