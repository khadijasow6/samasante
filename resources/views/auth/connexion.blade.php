<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · SamaSanté</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            background: #f3faf8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0b3d3a;
        }
        .carte {
            background: #fff;
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(11, 61, 58, 0.12);
            overflow: hidden;
        }
        .entete {
            background: #0b3d3a;
            color: #fff;
            padding: 28px;
            text-align: center;
        }
        .entete h1 { font-size: 26px; }
        .entete p { font-size: 13px; opacity: 0.8; margin-top: 6px; }
        form { padding: 28px; }
        label { display: block; font-size: 14px; margin-bottom: 6px; font-weight: bold; }
        input[type=email], input[type=password] {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #b5dcd5;
            border-radius: 8px;
            font-size: 15px;
            margin-bottom: 16px;
        }
        input:focus { outline: 2px solid #0f7b6c; border-color: #0f7b6c; }
        .souvenir { font-size: 13px; margin-bottom: 18px; }
        .souvenir input { margin-right: 6px; }
        button {
            width: 100%;
            padding: 12px;
            background: #0f7b6c;
            color: #fff;
            border: 0;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background: #0c6458; }
        .erreur {
            background: #fdecea;
            color: #b02a1c;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 16px;
        }
        .pied { text-align: center; font-size: 12px; color: #4f746e; padding: 0 28px 22px; }
    </style>
</head>
<body>
    <div class="carte">
        <div class="entete">
            <h1>SamaSanté</h1>
            <p>SAMU Municipal de Dakar</p>
        </div>

        <form method="POST" action="{{ route('connexion.envoyer') }}">
            @csrf

            @if ($errors->any())
                <div class="erreur">{{ $errors->first() }}</div>
            @endif

            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>

            <div class="souvenir">
                <label style="font-weight: normal;">
                    <input type="checkbox" name="se_souvenir" value="1"> Se souvenir de moi
                </label>
            </div>

            <button type="submit">Se connecter</button>
        </form>

        <p class="pied">Les comptes sont créés par l'administrateur.</p>
    </div>
</body>
</html>