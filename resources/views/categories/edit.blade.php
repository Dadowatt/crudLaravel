@extends('layouts.app')
@section('content')
<form method="post" action="{{ route('categories.update', $categorie) }}" class="form-control w-50 bg-secondary text-light mx-auto mt-3">
    @csrf
  @method('PUT')
  <div class="mb-3">
    <label for="nom" class="form-label">Nom de la catégorie</label>
    <input type="text" name="nom" class="form-control" id="nom" value="{{ old('nom', $categorie->nom) }}" required>
  </div>
  <div class="mb-3">
    <label for="description" class="form-label">description</label>
    <textarea name="description" id="description" class="form-control w-100" required>{{ old('description', $categorie->description) }}</textarea>
  </div>

  <button type="submit" class="btn btn-primary">Ajouter</button>
</form>
@endsection