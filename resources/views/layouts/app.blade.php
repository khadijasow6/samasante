<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'SamaSanté')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f3faf8; color: #0b3d3a; display: flex; min-height: 100vh; }
        aside { width: 240px; background: #0b3d3a; color: #fff; display: flex; flex-direction: column; padding: 20px 0; }
        aside .logo { font-size: 22px; font-weight: bold; padding: 0 22px 4px; }
        aside .sous-logo { font-size: 12px; opacity: 0.7; padding: 0 22px 22px; }
        aside nav a {
            display: block; color: #cfe8e3; text-decoration: none;
            padding: 11px 22px; font-size: 15px; border-left: 4px solid transparent;
        }
        aside nav a:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        aside nav a.actif { background: rgba(255, 255, 255, 0.12); color: #fff; border-left-color: #3fc5ae; }
        .contenu { flex: 1; display: flex; flex-direction: column; }
        header {
            background: #fff; padding: 14px 28px; display: flex;
            justify-content: space-between; align-items: center;
            border-bottom: 1px solid #d3e9e4;
        }
        header .titre { font-size: 20px; font-weight: bold; }
        header .utilisateur { display: flex; align-items: center; gap: 14px; font-size: 14px; }
        .badge { background: #e0efec; color: #0f7b6c; padding: 4px 12px; border-radius: 20px; font-size: 12px; }
        header button {
            background: #0f7b6c; color: #fff; border: 0; padding: 8px 14px;
            border-radius: 8px; cursor: pointer; font-size: 13px;
        }
        header button:hover { background: #0c6458; }
        main { padding: 28px; }
        .carte {
            background: #fff; border-radius: 12px; padding: 24px;
            box-shadow: 0 4px 16px rgba(11, 61, 58, 0.08);
        }
        .message { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
        .message.succes { background: #e6f4ec; color: #1f7a4d; }
        .message.erreur { background: #fdecea; color: #b02a1c; }
    </style>
</head>
<body>
    @php
        $role = auth()->user()->role;

        $menus = [
            'secretaire' => [
                ['Tableau de bord', 'tableau-de-bord'],
                ['Agenda', 'agenda'],
                ['File d\'attente', 'file-attente.index'],
                ['Patients', 'patients.index'],
                ['Facturation', 'facturation.index'],
                ['Organismes', 'organismes.index'],
            ],
            'medecin' => [
                ['Tableau de bord', 'tableau-de-bord'],
                ['Agenda', 'agenda'],
                ['File d\'attente', 'file-attente.index'],
                ['Patients', 'patients.index'],
                ['Consultations', 'consultations.index'],
                
                ['Disponibilités', 'disponibilites.index'],
            ['Notifications', 'notifications.index'],
            ],
            'administrateur' => [
                ['Tableau de bord', 'tableau-de-bord'],
                ['Comptes du personnel', 'personnel.index'],
                ['Spécialités', 'specialites.index'],
                ['Prestations et tarifs', 'prestations.index'],
            ],
        ];
    @endphp

    <aside>
        <div class="logo">SamaSanté</div>
        <div class="sous-logo">SAMU Municipal de Dakar</div>
        <nav>
            @foreach ($menus[$role] as [$libelle, $route])
                @if ($route === '#')
                    <a href="#">{{ $libelle }}</a>
                @else
                    <a href="{{ route($route) }}" class="{{ request()->routeIs($route) ? 'actif' : '' }}">{{ $libelle }}</a>
                @endif
            @endforeach
        </nav>
    </aside>

    <div class="contenu">
        <header>
            <div class="titre">@yield('titre', 'SamaSanté')</div>
            <div class="utilisateur">
                <span>{{ auth()->user()->prenom }} {{ auth()->user()->name }}</span>
                <span class="badge">{{ ucfirst($role) }}</span>
                <form method="POST" action="{{ route('deconnexion') }}">
                    @csrf
                    <button type="submit">Se déconnecter</button>
                </form>
            </div>
        </header>

        <main>
            @if (session('succes'))
                <div class="message succes">{{ session('succes') }}</div>
            @endif
            @if (session('erreur'))
                <div class="message erreur">{{ session('erreur') }}</div>
            @endif

            @yield('contenu')
        </main>
    </div>
</body>
</html>