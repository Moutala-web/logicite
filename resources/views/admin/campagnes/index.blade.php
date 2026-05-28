@extends('layouts.admin')

@section('title', 'Gestion des campagnes')

@section('content')

    @if(session('success'))
        <div style="background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-title" style="display:flex; justify-content:space-between; align-items:center;">
            <span>📅 Liste des campagnes</span>
            <a href="{{ route('admin.campagnes.create') }}"
               style="padding:8px 18px; background:linear-gradient(135deg,#1a56db,#1e429f); color:white; border-radius:8px; font-size:0.8rem; font-weight:500; text-decoration:none;">
                + Nouvelle campagne
            </a>
        </div>

        <table style="width:100%; border-collapse:collapse; font-size:0.875rem;">
            <thead>
                <tr style="background:#f7fafc;">
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Année universitaire</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Date début</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Date fin</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Statut</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($campagnes as $campagne)
                    <tr style="border-top:1px solid #e2e8f0;">
                        <td style="padding:10px 12px; font-weight:600; color:#1a202c;">{{ $campagne->annee_universitaire }}</td>
                        <td style="padding:10px 12px; color:#1a202c;">{{ $campagne->date_debut->format('d/m/Y') }}</td>
                        <td style="padding:10px 12px; color:#1a202c;">{{ $campagne->date_fin->format('d/m/Y') }}</td>
                        <td style="padding:10px 12px;">
                            @if($campagne->statut === 'ouverte')
                                <span style="background:#f0fff4; color:#276749; padding:4px 10px; border-radius:20px; font-size:0.75rem;">🟢 Ouverte</span>
                            @elseif($campagne->statut === 'fermee')
                                <span style="background:#fff5f5; color:#c53030; padding:4px 10px; border-radius:20px; font-size:0.75rem;">🔴 Fermée</span>
                            @else
                                <span style="background:#ebf4ff; color:#1a56db; padding:4px 10px; border-radius:20px; font-size:0.75rem;">📋 Résultats publiés</span>
                            @endif
                        </td>
                        <td style="padding:10px 12px;">
                            <div style="display:flex; gap:8px; flex-wrap:wrap;">

                                {{-- Bouton Ouvrir --}}
                                @if($campagne->statut === 'fermee')
                                    <form method="POST" action="{{ route('admin.campagnes.ouvrir', $campagne) }}">
                                        @csrf @method('PUT')
                                        <button type="submit" style="padding:5px 12px; background:#0f6e56; color:white; border:none; border-radius:6px; font-size:0.75rem; cursor:pointer;">
                                            🟢 Ouvrir
                                        </button>
                                    </form>
                                @endif

                                {{-- Bouton Fermer --}}
                                @if($campagne->statut === 'ouverte')
                                    <form method="POST" action="{{ route('admin.campagnes.fermer', $campagne) }}">
                                        @csrf @method('PUT')
                                        <button type="submit" style="padding:5px 12px; background:#c53030; color:white; border:none; border-radius:6px; font-size:0.75rem; cursor:pointer;">
                                            🔴 Fermer
                                        </button>
                                    </form>
                                @endif

                                {{-- Bouton Publier résultats --}}
                                @if($campagne->statut === 'fermee')
                                    <form method="POST" action="{{ route('admin.campagnes.publier', $campagne) }}">
                                        @csrf @method('PUT')
                                        <button type="submit" style="padding:5px 12px; background:#1a56db; color:white; border:none; border-radius:6px; font-size:0.75rem; cursor:pointer;">
                                            📋 Publier résultats
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:30px; text-align:center; color:#718096;">
                            Aucune campagne créée pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection