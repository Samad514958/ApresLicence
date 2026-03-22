@extends('layouts.app')

@section('content')
<h1>Liste des Emprunts Suivis</h1>
<a href="{{ route('emprunters.create') }}">Ajouter un emprunt</a>

@if(session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Étudiant</th>
        <th>Livre</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    @foreach($emprunters as $emprunter)
    <tr>
        <td>{{ $emprunter->id }}</td>
        <td>{{ $emprunter->student->nom ?? '' }}</td>
        <td>{{ $emprunter->livre->titre ?? '' }}</td>
        <td>{{ $emprunter->status }}</td>
        <td>
            <a href="{{ route('emprunters.edit', $emprunter->id) }}">Editer</a>
            <form action="{{ route('emprunters.destroy', $emprunter->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Supprimer cet emprunt ?')">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection