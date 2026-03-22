@extends('layouts.app')

@section('content')
<h1>Liste des Emprunts</h1>
<a href="{{ route('emprunts.create') }}">Ajouter un emprunt</a>

@if(session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Étudiant</th>
        <th>Livre</th>
        <th>Date Emprunt</th>
        <th>Date Retour</th>
        <th>Actions</th>
    </tr>
    @foreach($emprunts as $emprunt)
    <tr>
        <td>{{ $emprunt->id }}</td>
        <td>{{ $emprunt->student->nom ?? '' }}</td>
        <td>{{ $emprunt->livre->titre ?? '' }}</td>
        <td>{{ $emprunt->date_emprunt }}</td>
        <td>{{ $emprunt->date_retour }}</td>
        <td>
            <a href="{{ route('emprunts.edit', $emprunt->id) }}">Editer</a>
            <form action="{{ route('emprunts.destroy', $emprunt->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Supprimer cet emprunt ?')">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection