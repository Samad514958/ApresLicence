<!DOCTYPE html>
<html>
<head>
    <title>Liste des étudiants</title>
    <meta charset="UTF-8">
</head>
<body>

    <h1>Liste des étudiants</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Âge</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
                <tr>
                    <td>{{ $student['nom'] }}</td>
                    <td>{{ $student['prenom'] }}</td>
                    <td>{{ $student['age'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>