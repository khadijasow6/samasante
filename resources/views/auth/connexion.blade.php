<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · SamaSanté</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    @php
        $photos = glob(public_path('images/accueil/*.{jpg,jpeg,png,webp,avif}'), GLOB_BRACE) ?: [];
        usort($photos, function ($a, $b) {
            $ia = @getimagesize($a); $ib = @getimagesize($b);
            return (($ib[0] ?? 0) <=> ($ia[0] ?? 0));
        });
        $photo = $photos ? asset('images/accueil/' . basename($photos[0])) : null;
    @endphp
    <style>
        :root { --encre:#0a2e2b; --vert:#0f7b6c; --brume:#e6f2ee; --papier:#fafcfb; --alerte:#e5484d; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Figtree', Arial, sans-serif; color: var(--encre); background: var(--papier); min-height: 100vh; display: grid; grid-template-columns: 1.05fr 1fr; }

        .visuel { position: relative; overflow: hidden; color: #fff; padding: 48px; display: flex; flex-direction: column; justify-content: space-between; background: var(--encre); }
        .visuel .photo { position: absolute; inset: 0; background-size: cover; background-position: center; }
        .visuel::after { content: ""; position: absolute; inset: 0; background: linear-gradient(160deg, rgba(10,46,43,.92) 0%, rgba(15,123,108,.72) 100%); }
        .visuel > *:not(.photo) { position: relative; z-index: 1; }
        .marque { font-family: 'Bricolage Grotesque', Arial, sans-serif; font-weight: 700; font-size: 28px; letter-spacing: -.5px; }
        .marque small { display: block; font-family: 'Figtree', Arial, sans-serif; font-weight: 500; font-size: 14px; opacity: .8; letter-spacing: 0; margin-top: 2px; }
        .accroche h2 { font-family: 'Bricolage Grotesque', Arial, sans-serif; font-weight: 700; font-size: clamp(30px, 3.4vw, 46px); line-height: 1.08; letter-spacing: -1px; max-width: 14ch; }
        .accroche p { margin-top: 16px; max-width: 38ch; font-size: 16px; line-height: 1.5; opacity: .88; }
        .ecg { width: 100%; max-width: 360px; height: 60px; margin-top: 28px; }
        .ecg path { fill: none; stroke: #8be9d4; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 520; stroke-dashoffset: 520; animation: trace 2.6s ease-out .3s forwards; }
        @keyframes trace { to { stroke-dashoffset: 0; } }
        .bas { font-size: 13px; opacity: .75; }

        .formulaire { display: flex; align-items: center; justify-content: center; padding: 40px 24px; position: relative; }
        .retour { position: absolute; top: 28px; left: 32px; font-size: 14px; color: var(--vert); text-decoration: none; font-weight: 500; }
        .retour:hover { text-decoration: underline; }
        .bloc { width: 100%; max-width: 380px; }
        .bloc h1 { font-family: 'Bricolage Grotesque', Arial, sans-serif; font-size: 34px; letter-spacing: -.8px; }
        .bloc .sous { margin-top: 8px; color: #4f746e; font-size: 15px; line-height: 1.45; margin-bottom: 28px; }
        label.champ { display: block; font-size: 14px; font-weight: 600; margin-bottom: 7px; }
        .entree { position: relative; margin-bottom: 18px; }
        .entree input { width: 100%; padding: 13px 14px; border: 1.5px solid #cfe3de; border-radius: 10px; font: inherit; font-size: 15px; background: #fff; color: var(--encre); transition: border-color .15s, box-shadow .15s; }
        .entree input:focus { outline: none; border-color: var(--vert); box-shadow: 0 0 0 4px rgba(15,123,108,.14); }
        .afficher { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: 0; color: var(--vert); font: inherit; font-size: 13px; font-weight: 600; cursor: pointer; width: auto; padding: 6px 8px; }
        .souvenir { display: flex; align-items: center; gap: 8px; font-size: 14px; margin: 4px 0 22px; color: #35625c; }
        .souvenir input { width: 16px; height: 16px; accent-color: var(--vert); }
        button.envoyer { width: 100%; padding: 14px; background: var(--vert); color: #fff; border: 0; border-radius: 10px; font: inherit; font-size: 16px; font-weight: 600; cursor: pointer; transition: background .15s, transform .1s; }
        button.envoyer:hover { background: #0c6458; }
        button.envoyer:active { transform: translateY(1px); }
        button:focus-visible, a:focus-visible { outline: 3px solid rgba(15,123,108,.45); outline-offset: 2px; }
        .erreur { background: #fdecea; color: #a3261b; border-left: 4px solid var(--alerte); padding: 11px 14px; border-radius: 8px; font-size: 14px; margin-bottom: 18px; }
        .note { margin-top: 26px; font-size: 13px; color: #5d7f79; text-align: center; }

        @media (max-width: 860px) {
            body { grid-template-columns: 1fr; }
            .visuel { padding: 28px 24px; min-height: 0; }
            .accroche, .bas, .ecg { display: none; }
            .retour { position: static; display: inline-block; margin-bottom: 18px; }
            .formulaire { align-items: flex-start; flex-direction: column; }
        }
        @media (prefers-reduced-motion: reduce) { .ecg path { animation: none; stroke-dashoffset: 0; } }
    </style>
</head>
<body>
    <aside class="visuel">
        @if ($photo)
            <div class="photo" style="background-image: url('{{ $photo }}');"></div>
        @endif
        <div class="marque">SamaSanté<small>SAMU Municipal de Dakar</small></div>
        <div class="accroche">
            <h2>Un seul fil, du rendez-vous à la facture.</h2>
            <p>Planning des médecins, file d'attente, ordonnances et facturation IPM, au même endroit.</p>
            <svg class="ecg" viewBox="0 0 360 60" aria-hidden="true"><path d="M0 34 H90 L105 34 L116 10 L130 52 L142 22 L150 34 H230 L244 34 L254 16 L266 46 L276 34 H360"/></svg>
        </div>
        <div class="bas">Application de gestion des rendez-vous et de la facturation</div>
    </aside>

    <main class="formulaire">
        <a class="retour" href="{{ url('/') }}">Retour à l'accueil</a>
        <div class="bloc">
            <h1>Connexion</h1>
            <p class="sous">Entrez vos identifiants pour accéder à votre espace de travail.</p>

            <form method="POST" action="{{ route('connexion.envoyer') }}">
                @csrf

                @if ($errors->any())
                    <div class="erreur">{{ $errors->first() }}</div>
                @endif

                <label class="champ" for="email">Adresse e-mail</label>
                <div class="entree">
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>

                <label class="champ" for="password">Mot de passe</label>
                <div class="entree">
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                    <button type="button" class="afficher" id="afficher" aria-label="Afficher le mot de passe">Afficher</button>
                </div>

                <label class="souvenir">
                    <input type="checkbox" name="se_souvenir" value="1"> Se souvenir de moi
                </label>

                <button type="submit" class="envoyer">Se connecter</button>
            </form>

            <p class="note">Les comptes sont créés par l'administrateur.</p>
        </div>
    </main>

    <script>
        var champ = document.getElementById('password');
        var bouton = document.getElementById('afficher');
        bouton.addEventListener('click', function () {
            var cache = champ.type === 'password';
            champ.type = cache ? 'text' : 'password';
            bouton.textContent = cache ? 'Masquer' : 'Afficher';
        });
    </script>
</body>
</html>