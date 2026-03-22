@extends('layouts.app')

@section('content')
<h1>Liste des Livres</h1>
<a href="{{ route('livres.create') }}">Ajouter un livre</a>

@if(session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Catégorie</th>
        <th>Actions</th>
    </tr>
    @foreach($livres as $livre)
    <tr>
        <td>{{ $livre->id }}</td>
        <td>{{ $livre->titre }}</td>
        <td>{{ $livre->auteur }}</td>
        <td>{{ $livre->category->name ?? '' }}</td>
        <td>
            <a href="{{ route('livres.edit', $livre->id) }}">Editer</a>
            <form action="{{ route('livres.destroy', $livre->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Supprimer ce livre ?')">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection