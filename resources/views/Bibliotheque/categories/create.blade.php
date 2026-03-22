@extends('layouts.app')

@section('content')
<h1>Ajouter une Catégorie</h1>

<form action="{{ route('categories.store') }}" method="POST">
    @csrf
    <label>Nom:</label>
    <input type="text" name="nom" required><br>

    <button type="submit">Enregistrer</button>
</form>
@endsection