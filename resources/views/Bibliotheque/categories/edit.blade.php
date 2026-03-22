@extends('layouts.app')

@section('content')
<h1>Modifier la Catégorie</h1>

<form action="{{ route('categories.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nom:</label>
    <input type="text" name="name" value="{{ $category->name }}" required><br>
    <button type="submit">Mettre à jour</button>
</form>
@endsection