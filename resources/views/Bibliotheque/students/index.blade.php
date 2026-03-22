@extends('layouts.app')

@section('content')
<h1>Liste des Étudiants</h1>
<a href="{{ route('students.create') }}">Ajouter un étudiant</a>

@if(session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>
    @foreach($students as $student)
    <tr>
        <td>{{ $student->id }}</td>
        <td>{{ $student->nom }}</td>
        <td>{{ $student->prenom }}</td>
        <td>{{ $student->email }}</td>
        <td>
            <a href="{{ route('students.edit', $student->id) }}">Editer</a>
            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection