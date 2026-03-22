@extends('layouts.app')

@section('content')
<h1>Ajouter un Livre</h1>

<form action="{{ route('livres.store') }}" method="POST">
    @csrf
    <label>Titre:</label>
    <input type="text" name="titre" required><br>

    <label>Auteur:</label>
    <input type="text" name="auteur" required><br>

    <label>Catégorie:</label>
    <select name="category_id" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select><br>

    <button type="submit">Enregistrer</button>
</form>
@endsection