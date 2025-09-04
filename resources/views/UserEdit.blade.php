<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Utilisateur</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f4f4;
            padding: 2rem;
        }
        .form-container {
            background-color: white;
            padding: 2rem;
            max-width: 500px;
            margin: auto;
            border-radius: 0.5rem;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        label, input, button {
            display: block;
            width: 100%;
            margin-bottom: 1rem;
        }
        input {
            padding: 0.75rem;
            border: 1px solid #ccc;
            border-radius: 0.4rem;
        }
        button {
            background-color: #4b0082;
            color: white;
            border: none;
            padding: 0.75rem;
            border-radius: 0.4rem;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Modifier Utilisateur</h2>
        <form method="POST" action="{{ route('user.update', $user->id) }}">
            @csrf
            @method('PUT')

            <label for="name">Nom</label>
            <input type="text" name="name" value="{{ $user->name }}" required>

            <label for="email">Email</label>
            <input type="email" name="email" value="{{ $user->email }}" required>

            <button type="submit">Enregistrer</button>
        </form>
    </div>
</body>
</html>
