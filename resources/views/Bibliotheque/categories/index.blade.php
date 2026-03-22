@extends('layouts.app')

@section('content')
<h1>Liste des Catégories</h1>
<a href="{{ route('categories.create') }}">Ajouter une catégorie</a>

@if(session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Actions</th>
    </tr>
    @foreach($categories as $category)
    <tr>
        <td>{{ $category->id }}</td>
        <td>{{ $category->name }}</td>
        <td>
            <a href="{{ route('categories.edit', $category->id) }}">Editer</a>
            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection