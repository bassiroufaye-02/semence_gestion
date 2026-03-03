<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Page des Semences</title>
<head>
    <style>
        /* Global styles */
       body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        margin: 0;
        padding: 0;
       }
       /* Container */
       .container {
        width: 80%;
        margin: 20px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
       }
       /* Table Styles */
       table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
       }
       th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
       }
       th {
        background-color: #1a7f05e7;
        color: white;
       }
       tbody tr:hover {
        background-color: #f1f1f1;
       }
       /* Buttons */
       .btn-primary {
        display: inline-block;
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin-bottom: 10px;
       }
       .btn-primary:hover {
        background-color: #0056b3;
       }
       .btn-edit, .btn-delete {
        padding: 6px 12px;
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
        margin-right: 5px;
       }
       .btn-edit {
        background-color: #ffb84d;
        color: white;
       }
       .btn-edit:hover {
        background-color: #e69500;
       }
       .btn-delete {
        background-color: #ff4d4d;
        color: white;
       }
       .btn-delete:hover {
        background-color: #e60000;
       }
       /* Header */
       h1 {
        color: #333;
        font-size: 32px;
        margin-bottom: 20px;
        text-align: center;
       }
        </style>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Gestion TP1</title>
</head>
<body>
    {{--  <h1>Bienvenue sur ma page </h1> --}}
    <div class="container">
        <h1>Liste des Semences</h1>
        <a href="{{ route('semences.create') }}" class="btn btn-primary">Ajouter une
       semence</a>
        <table class="table">
        <thead>
        <tr>
        <th>Nom</th>
        <th>Type</th>
        <th>Quantité</th>
        <th>Date d'achat</th>
        <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($semences as $semence)
        <tr>
        <td>{{ $semence->nom }}</td>
        <td>{{ $semence->type }}</td>
        <td>{{ $semence->quantite }}</td>
        <td>{{ $semence->date_achat }}</td>
        <td>
        <a href="{{ route('semences.edit', $semence->id) }}"
       class="btn-edit">Modifier</a>
        <form action="{{ route('semences.destroy', $semence->id) }}"
       method="POST" style="display:inline;">
        @csrf
       @method('DELETE')
        <button type="submit" class="btndelete">Supprimer</button>
                     </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
