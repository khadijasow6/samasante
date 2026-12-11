@extends('layouts.app')

@section('titre', 'Notifications')

@section('contenu')
    <style>
        .nt-barre { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }
        .nt-barre h2 { margin: 0; color: #0a2e2b; }
        .nt-liste { display: grid; gap: 10px; }
        .nt-carte { display: flex; justify-content: space-between; align-items: center; gap: 16px; background: #fff; border: 1px solid #cfe0db; border-left: 5px solid #cfe0db; border-radius: 10px; padding: 14px 18px; }
        .nt-carte.nonlu { border-left-color: #0f7b6c; background: #f2f8f6; }
        .nt-message { color: #0a2e2b; margin: 0 0 4px; }
        .nt-carte.nonlu .nt-message { font-weight: 700; }
        .nt-date { color: #5b7a74; font-size: .85rem; }
        .nt-bouton { background: #0f7b6c; color: #fff; border: 0; border-radius: 8px; padding: 9px 16px; font-weight: 600; cursor: pointer; white-space: nowrap; }
        .nt-bouton:hover { background: #0a2e2b; }
        .nt-bouton.clair { background: #fff; color: #0a2e2b; border: 1px solid #cfe0db; }
        .nt-vide { color: #5b7a74; background: #fff; border: 1px dashed #cfe0db; border-radius: 10px; padding: 28px; text-align: center; }
        .nt-pages { display: flex; gap: 12px; margin-top: 16px; }
        .nt-pages a { color: #0f7b6c; font-weight: 600; text-decoration: none; }
    </style>

    <div class="nt-barre">
        <h2>Notifications</h2>
        @if ($notifications->contains(fn ($n) => ! $n->lu))
            <form method="POST" action="{{ route('notifications.tout-lire') }}">
                @csrf
                <button type="submit" class="nt-bouton clair">Tout marquer comme lu</button>
            </form>
        @endif
    </div>

    @if ($notifications->isEmpty())
        <div class="nt-vide">Aucune notification pour le moment.</div>
    @else
        <div class="nt-liste">
            @foreach ($notifications as $n)
                <div class="nt-carte {{ $n->lu ? '' : 'nonlu' }}">
                    <div>
                        <p class="nt-message">{{ $n->message }}</p>
                        <span class="nt-date">{{ $n->created_at->format('d/m/Y à H:i') }}</span>
                    </div>
                    <form method="POST" action="{{ route('notifications.lire', $n->id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="nt-bouton">{{ $n->lien ? 'Ouvrir' : 'Marquer comme lu' }}</button>
                    </form>
                </div>
            @endforeach
        </div>

        @if ($notifications->hasPages())
            <div class="nt-pages">
                @if ($notifications->previousPageUrl())
                    <a href="{{ $notifications->previousPageUrl() }}">Page précédente</a>
                @endif
                @if ($notifications->nextPageUrl())
                    <a href="{{ $notifications->nextPageUrl() }}">Page suivante</a>
                @endif
            </div>
        @endif
    @endif
@endsection