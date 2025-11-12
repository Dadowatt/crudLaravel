@extends('layouts.app')
@section('content')
<a href="{{ route('produits.create') }}" class="btn btn-success mb-3">ajouter un produit</a>

    <form method="get" action="{{ route('produits.index') }}" class="row g-2">
        <div class="col-md-2">
            <input type="search" class="form-input p-1 rounded border border-secondary" placeholder="chercher un produit" name="search">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </div>
        <div class="col-md-4 offset-md-4">
            <select name="categorie_id" class="form-select" onchange="this.form.submit()">
            <option value="">filtrer par catégorie</option>
            @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('categorie_id') == $cat->id)>
                {{ $cat->nom }}
            </option>
            @endforeach
        </select>
        </div>
    </form>

<div class="row">
    <h2>liste des produits:</h2>
    @foreach ($produits as $produit)
    <div class="col mt-3">
        <div class="card" style="width: 15rem;">
            <div class="card-header">
            <img src="{{ asset('storage/' . $produit->image) }}" alt="" class="card-img-top">
            </div>
            <div class="card-body">
                <div class="card-title"><span class="fw-bold">Prix: </span>{{ $produit->nom }}</div>
                <div class="card-title"><span class="fw-bold">Prix: </span>{{ $produit->prix }}</div>
                <div class="card-text"><span class="fw-bold">Description: </span>{{ $produit->description }}</div>
                <div class="card-text">quantité: <span class="fw-bold">
                    @if ($produit->quantité >=1)
    <p class="badge bg-success">Disponible</p>
    @else
    <span class="badge bg-danger">Indisponible</span>
    @endif
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('produits.show', $produit) }}" class="btn btn-primary">
                    <i class="bi bi-eye-fill"></i></a>
                <a href="{{ route('produits.edit', $produit) }}" class="btn btn-warning"><i class="bi bi-pencil-square"></i></a>
                <form method="post" action="{{ route('produits.destroy', $produit) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('voulez-vous vraiment supprimer?')"><i class="bi bi-trash-fill"></i></button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection