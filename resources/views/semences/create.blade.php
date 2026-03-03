<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TP G-Semence</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
        }

        .container {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            width: 400px;
            max-width: 100%;
            text-align: center;
        }

        h1 {
            color: #593a9d;
            font-size: 24px;
            margin-bottom: 5px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #555;
            text-align: left;
            margin-bottom: 5px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #6182f1;
            outline: none;
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background: #45a049;
            transform: scale(1.05);
        }

        @media (max-width: 500px) {
            .container {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <div>
        <h1>Ajout Semence</h1>
        <form action="{{ route('semences.store') }}" method="POST">
            @csrf

            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" required>

            <label for="type">Type</label>
            <select name="type" id="type" required>
                <option value="" disabled selected> Sélectionnez un type </option>
                <option value="Céréale">Céréale</option>
                <option value="Légumineuse">Légumineuse</option>
                <option value="Fruit">Fruit</option>
                <option value="Légume">Légume</option>
                <option value="Autre">Autre</option>
            </select>

            <label for="description">Description</label>
            <textarea name="description" id="description"></textarea>

            <label for="quantite">Quantité</label>
            <input type="number" name="quantite" id="quantite" required min="1">

            <label for="date_achat">Date d'achat</label>
            <input type="date" name="date_achat" id="date_achat" required>

            <button type="submit">Ajouter</button>
        </form>
    </div>
</body>

</html>
