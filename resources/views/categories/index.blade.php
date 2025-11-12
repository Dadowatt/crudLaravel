@extends('layouts.app')
@section('content')
<a href="{{ route('categories.create') }}" class="btn btn-success mb-2">ajouter un catégorie</a>
<table class="table table-bordered mt-3">
  <thead>
    <tr>
      <th scope="col">Nom</th>
      <th scope="col">Description</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($categories as $cat)
    <tr>
      <td>{{ $cat->nom }}</td>
      <td>{{$cat->description}}</td>
      <td>
        <a href="{{ route('categories.show', $cat) }}" class="btn btn-sm btn-primary">voir</a>
        <a href="{{ route('categories.edit', $cat) }}" class="btn btn-sm btn-primary">modifier</a>
        <form method="post" action="{{ route('categories.destroy', $cat) }}" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">supprimer</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection