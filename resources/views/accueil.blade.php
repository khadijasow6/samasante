<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SamaSanté, SAMU Municipal de Dakar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --encre: #0a2e2b;
            --vert: #0f7b6c;
            --brume: #e6f2ee;
            --papier: #fafcfb;
            --alerte: #e5484d;
            --texte: #34524d;
            --titre: 'Bricolage Grotesque', 'Figtree', system-ui, sans-serif;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0; font-family: 'Figtree', system-ui, sans-serif; font-size: 18px;
            line-height: 1.6; color: var(--texte); background: var(--papier);
        }
        h1, h2, h3 { font-family: var(--titre); color: var(--encre); margin: 0; }
        a { color: inherit; }
        a:focus-visible, .btn:focus-visible, .points button:focus-visible { outline: 3px solid var(--encre); outline-offset: 3px; }
        .conteneur { max-width: 1120px; margin: 0 auto; padding: 0 28px; }

        .entete { display: flex; align-items: center; justify-content: space-between; padding: 22px 0; gap: 20px; }
        .marque { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .marque strong { font-family: var(--titre); font-size: 1.5rem; color: var(--encre); letter-spacing: -0.02em; }
        .marque small { display: block; font-size: .8rem; color: var(--texte); line-height: 1.2; }
        .nav { display: flex; align-items: center; gap: 28px; font-size: .98rem; font-weight: 500; }
        .nav a.lien { text-decoration: none; }
        .nav a.lien:hover { text-decoration: underline; text-underline-offset: 5px; }

        .btn {
            display: inline-block; background: var(--vert); color: #fff; text-decoration: none;
            font-weight: 600; padding: 14px 28px; border-radius: 999px; transition: background .2s;
        }
        .btn:hover { background: var(--encre); }
        .btn.petit { padding: 10px 22px; font-size: .95rem; }

        /* Bannière photos */
        .banniere {
            position: relative; height: min(360px, 60vw); min-height: 220px; border-radius: 28px; overflow: hidden;
            background: var(--brume); box-shadow: 0 24px 60px rgba(10, 46, 43, .18);
        }
        .banniere img {
            position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center 30%;
            opacity: 0; transition: opacity 1.2s ease;
        }
        .banniere img.actif { opacity: 1; }
        .banniere img { object-fit: contain; object-position: center; z-index: 1; transition: opacity .8s ease; }
        .banniere .fond { position: absolute; inset: -40px; background-size: cover; background-position: center; filter: blur(30px) saturate(1.15); opacity: 0; transition: opacity .8s ease; }
        .banniere img.actif + .fond { opacity: 1; }
        .points { z-index: 3; }
        .points { position: absolute; left: 50%; bottom: 16px; transform: translateX(-50%); display: flex; gap: 8px; }
        .points button {
            width: 10px; height: 10px; border-radius: 999px; border: 0; padding: 0; cursor: pointer;
            background: rgba(255, 255, 255, .65); box-shadow: 0 1px 4px rgba(0, 0, 0, .35); transition: width .3s, background .3s;
        }
        .points button.actif { width: 28px; background: #fff; }

        /* Titre */
        .hero { padding: 56px 0 0; }
        .hero h1 {
            font-size: clamp(2.5rem, 6.6vw, 5.4rem); font-weight: 800; line-height: 1.02;
            letter-spacing: -0.035em; max-width: 15ch;
        }
        .hero p { max-width: 54ch; margin: 28px 0 0; font-size: 1.15rem; }
        .actions { display: flex; align-items: center; gap: 28px; margin-top: 36px; flex-wrap: wrap; }
        .actions a.lien { font-weight: 600; color: var(--encre); text-underline-offset: 5px; }

        .pouls { margin-top: 48px; line-height: 0; }
        .pouls svg { width: 100%; height: auto; min-height: 110px; display: block; }
        .pouls path {
            fill: none; stroke: var(--vert); stroke-width: 3; stroke-linecap: round; stroke-linejoin: round;
            stroke-dasharray: 1; stroke-dashoffset: 1; animation: tracer 2.8s ease-out .3s forwards;
        }
        .pouls circle { fill: var(--alerte); opacity: 0; animation: apparaitre .3s ease-out 3s forwards; }
        .pouls circle.onde { fill: none; stroke: var(--alerte); stroke-width: 2; opacity: 0; transform-origin: 1128px 100px;
            animation: onde 2s ease-out 3.1s infinite; }
        @keyframes tracer { to { stroke-dashoffset: 0; } }
        @keyframes apparaitre { to { opacity: 1; } }
        @keyframes onde { 0% { opacity: .7; transform: scale(1); } 100% { opacity: 0; transform: scale(3.2); } }

        .parcours { padding: 96px 0 40px; }
        .parcours h2, .roles h2 { font-size: clamp(1.9rem, 4vw, 2.8rem); font-weight: 800; letter-spacing: -0.03em; line-height: 1.1; max-width: 22ch; }
        .parcours .intro { margin: 14px 0 0; max-width: 52ch; }
        .etapes {
            list-style: none; padding: 0; margin: 56px 0 0; display: grid;
            grid-template-columns: repeat(5, 1fr); gap: 28px; position: relative;
        }
        .etapes::before { content: ""; position: absolute; left: 19px; right: 19px; top: 19px; height: 2px; background: var(--vert); opacity: .3; }
        .etapes li { position: relative; }
        .pastille {
            width: 38px; height: 38px; border-radius: 50%; background: var(--vert); color: #fff;
            font-family: var(--titre); font-weight: 800; display: grid; place-items: center; position: relative; z-index: 1;
        }
        .etapes h3 { margin: 18px 0 6px; font-size: 1.3rem; letter-spacing: -0.02em; }
        .etapes p { margin: 0; font-size: .98rem; line-height: 1.55; }
        .etapes .qui { display: block; margin-top: 10px; font-size: .9rem; font-weight: 600; color: var(--vert); }

        .roles { background: var(--brume); padding: 88px 0; margin-top: 72px; }
        .colonnes { display: grid; grid-template-columns: repeat(3, 1fr); gap: 48px; margin-top: 48px; }
        .role { border-left: 3px solid var(--vert); padding-left: 24px; }
        .role h3 { font-size: 1.5rem; letter-spacing: -0.02em; margin-bottom: 12px; }
        .role ul { list-style: none; margin: 0; padding: 0; }
        .role li { margin-bottom: 10px; line-height: 1.5; }

        .patients { background: var(--encre); color: #cfe6e1; padding: 100px 0; }
        .patients .grille { display: grid; grid-template-columns: 1.1fr .9fr; gap: 64px; align-items: center; }
        .patients h2 { color: #fff; font-size: clamp(2.2rem, 5.4vw, 4rem); font-weight: 800; letter-spacing: -0.035em; line-height: 1.04; }
        .patients p { margin: 24px 0 0; max-width: 46ch; font-size: 1.1rem; }
        .bulle {
            background: #d9f5d3; color: #1c2b28; border-radius: 18px 18px 18px 4px; padding: 18px 20px;
            font-size: 1rem; line-height: 1.5; box-shadow: 0 18px 40px rgba(0, 0, 0, .25); max-width: 380px;
            margin-left: auto;
        }
        .bulle small { display: block; margin-top: 8px; color: #5b7a60; font-size: .78rem; text-align: right; }
        .legende { text-align: right; font-size: .85rem; margin-top: 14px; color: #9fc4bc; max-width: 380px; margin-left: auto; }

        .pied { padding: 36px 0; font-size: .92rem; }
        .pied .conteneur { display: flex; justify-content: space-between; gap: 20px; flex-wrap: wrap; }

        @media (max-width: 880px) {
            .nav .lien { display: none; }
            .banniere { border-radius: 20px; }
            .etapes { grid-template-columns: 1fr; gap: 30px; }
            .etapes::before { left: 19px; right: auto; top: 19px; bottom: 19px; width: 2px; height: auto; }
            .etapes li { padding-left: 64px; }
            .etapes .pastille { position: absolute; left: 0; top: 0; }
            .etapes h3 { margin-top: 0; }
            .colonnes { grid-template-columns: 1fr; gap: 36px; }
            .patients .grille { grid-template-columns: 1fr; gap: 44px; }
            .bulle, .legende { margin-left: 0; }
            .legende { text-align: left; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .banniere img { transition: none; }
            .pouls path { animation: none; stroke-dashoffset: 0; }
            .pouls circle { animation: none; opacity: 1; }
            .pouls circle.onde { display: none; }
        }
    </style>
</head>
<body>
    <div class="conteneur">
        <header class="entete">
            <a href="{{ route('accueil') }}" class="marque" aria-label="SamaSanté, accueil">
                <svg width="38" height="38" viewBox="0 0 38 38" aria-hidden="true">
                    <rect width="38" height="38" rx="11" fill="#0f7b6c"/>
                    <path d="M5 21h7l3-8 5 14 3-9 2 3h8" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>
                    <strong>SamaSanté</strong>
                    <small>SAMU Municipal de Dakar</small>
                </span>
            </a>
            <nav class="nav" aria-label="Navigation principale">
                <a class="lien" href="#parcours">Parcours</a>
                <a class="lien" href="#roles">Équipes</a>
                <a class="lien" href="#patients">Patients</a>
                <a class="btn petit" href="{{ route('connexion') }}">Se connecter</a>
            </nav>
        </header>

        @php
            $photos = collect(glob(public_path('images/accueil/*.{jpg,jpeg,png,webp,avif}'), GLOB_BRACE))->sort()->sortBy(fn ($f) => (($s = @getimagesize($f)) && $s[0] >= $s[1]) ? 0 : 1)->values();
        @endphp
        @if ($photos->isNotEmpty())
            <div class="banniere" aria-label="Photos du SAMU">
                @foreach ($photos as $i => $photo)
                    <img src="{{ asset('images/accueil/' . basename($photo)) }}" alt="" class="{{ $i === 0 ? 'actif' : '' }}">
                    <div class="fond" style="background-image: url('{{ asset('images/accueil/' . basename($photo)) }}');"></div>
                @endforeach
                @if ($photos->count() > 1)
                    <div class="points">
                        @foreach ($photos as $i => $photo)
                            <button type="button" class="{{ $i === 0 ? 'actif' : '' }}" aria-label="Photo {{ $i + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <section class="hero">
            <h1>Un seul fil, du rendez-vous à la facture.</h1>
            <p>
                SamaSanté réunit les rendez-vous, la file d'attente, les consultations sur place ou par vidéo,
                les ordonnances et la facturation du SAMU Municipal de Dakar.
            </p>
            <div class="actions">
                <a class="btn" href="{{ route('connexion') }}">Se connecter</a>
                <a class="lien" href="#parcours">Voir le parcours d'un patient</a>
            </div>

            <div class="pouls" aria-hidden="true">
                <svg viewBox="0 0 1200 170" preserveAspectRatio="xMaxYMid meet">
                    <path pathLength="1" d="M0,100 L240,100 L256,100 L268,88 L282,100 L330,100 L346,108 L362,24 L378,142 L392,100 L470,100 L486,92 L506,100 L600,100 L616,108 L632,34 L648,136 L662,100 L760,100 L776,90 L792,100 L880,100 L896,108 L912,28 L928,140 L942,100 L1128,100"/>
                    <circle class="onde" cx="1128" cy="100" r="7"/>
                    <circle cx="1128" cy="100" r="7"/>
                </svg>
            </div>
        </section>
    </div>

    <section class="parcours" id="parcours">
        <div class="conteneur">
            <h2>Le parcours d'un patient au SAMU</h2>
            <p class="intro">Cinq étapes, toutes suivies dans la même application, sans ressaisie.</p>

            <ol class="etapes">
                <li>
                    <div class="pastille">1</div>
                    <h3>Rendez-vous</h3>
                    <p>Un médecin et un créneau libre sont choisis. Le patient reçoit les détails sur WhatsApp.</p>
                    <span class="qui">Secrétaire</span>
                </li>
                <li>
                    <div class="pastille">2</div>
                    <h3>Arrivée</h3>
                    <p>Le jour même, le patient entre dans la file d'attente avec son numéro d'ordre.</p>
                    <span class="qui">Secrétaire</span>
                </li>
                <li>
                    <div class="pastille">3</div>
                    <h3>Consultation</h3>
                    <p>Le médecin reçoit le patient sur place ou en vidéo, puis note le diagnostic et les actes réalisés.</p>
                    <span class="qui">Médecin</span>
                </li>
                <li>
                    <div class="pastille">4</div>
                    <h3>Ordonnance</h3>
                    <p>Les médicaments sont prescrits, et l'ordonnance s'imprime ou s'enregistre en PDF.</p>
                    <span class="qui">Médecin</span>
                </li>
                <li>
                    <div class="pastille">5</div>
                    <h3>Facturation</h3>
                    <p>La part de l'IPM ou de l'assurance est calculée, et le patient règle le reste.</p>
                    <span class="qui">Secrétaire</span>
                </li>
            </ol>
        </div>
    </section>

    <section class="roles" id="roles">
        <div class="conteneur">
            <h2>Chacun voit ce qui le concerne</h2>

            <div class="colonnes">
                <div class="role">
                    <h3>Secrétaire</h3>
                    <ul>
                        <li>Programme et modifie les rendez-vous, urgences comprises.</li>
                        <li>Gère l'arrivée des patients et la file d'attente.</li>
                        <li>Facture, enregistre les paiements et suit les organismes.</li>
                    </ul>
                </div>
                <div class="role">
                    <h3>Médecin</h3>
                    <ul>
                        <li>Définit ses horaires et ses absences.</li>
                        <li>Mène la consultation, sur place ou par vidéo.</li>
                        <li>Rédige l'ordonnance et la remet au patient.</li>
                    </ul>
                </div>
                <div class="role">
                    <h3>Administrateur</h3>
                    <ul>
                        <li>Crée les comptes du personnel.</li>
                        <li>Gère les spécialités médicales.</li>
                        <li>Fixe le catalogue des prestations et leurs tarifs.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="patients" id="patients">
        <div class="conteneur grille">
            <div>
                <h2>Pas de compte à créer.</h2>
                <p>
                    Le personnel du SAMU enregistre votre dossier. Vous recevez la date, l'heure et,
                    pour une téléconsultation, le lien de la salle vidéo directement sur WhatsApp.
                    Aucune information médicale n'est écrite dans le message.
                </p>
            </div>
            <div>
                <div class="bulle">
                    Bonjour Awa, votre rendez-vous au SAMU Municipal de Dakar est prévu le 14/12/2026 à 09:00 avec le Dr Ndiaye.
                    <small>09:02</small>
                </div>
                <div class="legende">Exemple de message envoyé au patient</div>
            </div>
        </div>
    </section>

    <footer class="pied">
        <div class="conteneur">
            <span>SamaSanté, SAMU Municipal de Dakar, Sénégal</span>
            <span>Accès réservé au personnel · © {{ date('Y') }}</span>
        </div>
    </footer>

    <script>
        (function () {
            var imgs = document.querySelectorAll('.banniere img');
            var pts = document.querySelectorAll('.points button');
            var ban = document.querySelector('.banniere');
            if (!ban || imgs.length < 2) { return; }
            var i = 0, t = null;
            function aller(n) {
                imgs[i].classList.remove('actif'); pts[i].classList.remove('actif');
                i = (n + imgs.length) % imgs.length;
                imgs[i].classList.add('actif'); pts[i].classList.add('actif');
            }
            function demarrer() {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
                clearInterval(t);
                t = setInterval(function () { aller(i + 1); }, 3000);
            }
            pts.forEach(function (b, n) {
                b.addEventListener('click', function () { clearInterval(t); aller(n); demarrer(); });
            });
            ban.addEventListener('mouseenter', function () { clearInterval(t); });
            ban.addEventListener('mouseleave', demarrer);
            demarrer();
        })();
    </script>
</body>
</html>