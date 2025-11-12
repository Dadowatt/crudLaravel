@extends('layouts.app')
@section('content')
<form method="post" action="{{ route('produits.update', $produit) }}" enctype="multipart/form-data"
 class="form-control w-50 mx-auto bg-primary-subtle shadow">
    @csrf
    @method('PUT')
    <div class="mb-3">
  <label for="image" class="form-label">image</label>
  <input type="file" name="image" required>
</div>
    <div class="mb-3">
  <label for="nom" class="form-label">nom</label>
  <input type="text" name="nom" value="{{ old('nom', $produit->nom) }}" class="form-control" id="nom" required>
</div>
    <div class="mb-3">
  <label for="prix" class="form-label">prix</label>
  <input type="number" name="prix" value="{{ old('prix', $produit->prix) }}" class="form-control" id="prix" required>
</div>
<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control w-100" name="description" id="description" rows="3">{{ old('description', $produit->description) }}</textarea>
</div>
<div class="mb-3">
  <select name="categorie_id" id="categorie_id" class="form-select">
    @foreach ($categories as $cat)
    <option value="">-- choisir un categorie --</option>
    <option value="{{ $cat->id }}" @selected(old('categorie_id', $produit->categorie_id ?? '') == $cat->id)>
      {{ $cat->nom }}
    </option>
    @endforeach
  </select>
</div>
<div class="mb-3">
<label for="quantité" class="form-label">quantité</label>
<input type="number" name="quantité" value="{{ old('quantité', $produit->quantité) }}" class="form-control" id="quantité" required>
</div>
<div class="mb-3 text-center">
    <button type="submit" class="btn btn-primary w-100">modifier</button>
</div>
</form>
@endsection