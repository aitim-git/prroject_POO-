<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MediStyle 💜</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f4ff;
            margin: 0;
            color: #3a1c71;
        }

        header {
            background-color: #a95fc9;
            color: white;
            padding: 1rem;
            text-align: center;
            font-size: 1.8rem;
            font-weight: bold;
        }

        .container {
            padding: 2rem;
            max-width: 800px;
            margin: auto;
        }

        form {
            background: white;
            padding: 1rem;
            border-radius: 12px;
            box-shadow: 0 0 10px #d2b6ff;
            margin-bottom: 2rem;
        }

        input, button {
            width: 100%;
            padding: 0.5rem;
            margin-top: 0.5rem;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
        }

        button {
            background-color: #a95fc9;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 1rem;
        }

        .card {
            background: white;
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 12px;
            box-shadow: 0 0 8px #e3d0ff;
        }

        .card h3 {
            margin: 0;
            color: #6b3fa0;
        }

        .card p {
            margin: 0.3rem 0;
        }

        .footer {
            text-align: center;
            color: #888;
            margin-top: 3rem;
            font-size: 0.9rem;
        }

        .message {
            color: green;
            font-weight: bold;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<header>Medicaments</header>

<div class="container">

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    {{-- Formulaire visible seulement pour admin et gerant --}}
    @auth
        @if (Auth::user()->role === 'admin' || Auth::user()->role === 'gerant')
            <form method="POST" action="{{ route('medicaments.store') }}">
                @csrf
                <h2>Ajouter un médicament</h2>
                <input type="text" name="nom" placeholder="Nom du médicament" required>
                <input type="text" name="prix_vente" placeholder="Prix de vente">
                <input type="text" name="prix_achat" placeholder="Prix d’achat">
                <input type="text" name="qualite" placeholder="Qualité (ex: très bon)">
                <button type="submit">Ajouter</button>
            </form>
        @endif
    @endauth

    {{-- Liste des médicaments --}}
    @foreach($medicaments as $med)
        <div class="card">
            <h3>{{ $med->nom }}</h3>
            <p><strong>Prix de vente :</strong> {{ $med->prix_vente }}</p>
            <p><strong>Prix d’achat :</strong> {{ $med->prix_achat }}</p>
            <p><strong>Qualité :</strong> {{ $med->qualite }}</p>

            {{-- Bouton Supprimer visible seulement pour admin et gerant --}}
            @auth
                @if (Auth::user()->role === 'admin' || Auth::user()->role === 'gerant')
                    <form method="POST" action="{{ route('medicaments.destroy', $med->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit">🗑 Supprimer</button>
                    </form>
                @endif
            @endauth
        </div>
    @endforeach

</div>

<div class="footer"></div>

</body>
</html>
