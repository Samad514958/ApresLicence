@extends('layouts.app')

@section('content')
<h1>Modifier le Livre</h1>

<form action="{{ route('livres.update', $livre->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Titre:</label>
    <input type="text" name="titre" value="{{ $livre->titre }}" required><br>

    <label>Auteur:</label>
    <input type="text" name="auteur" value="{{ $livre->auteur }}" required><br>

    <label>Catégorie:</label>
    <select name="category_id" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ $livre->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
        @endforeach
    </select><br>

    <button type="submit">Mettre à jour</button>
</form>
@endsection