@extends('layouts.admin')

@section('title', 'Gestion des chambres')

@section('content')

    {{-- Message succès affiché après une action réussie --}}
    @if(session('success'))
        <div style="background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background:#fff5f5; border:1px solid #fc8181; color:#c53030; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div class="card">
        {{-- Titre + bouton ajouter --}}
        <div class="card-title" style="display:flex; justify-content:space-between; align-items:center;">
            <span>🏠 Liste des chambres</span>
            <a href="{{ route('admin.chambres.create') }}"
               style="padding:8px 18px; background:linear-gradient(135deg,#1a56db,#1e429f); color:white; border-radius:8px; font-size:0.8rem; font-weight:500; text-decoration:none;">
                + Ajouter une chambre
            </a>
        </div>

        {{-- Tableau des chambres --}}
        <table style="width:100%; border-collapse:collapse; font-size:0.875rem;">
            <thead>
                <tr style="background:#f7fafc;">
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Numéro</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Bâtiment</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Étage</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Type</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Prix mensuel</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Statut</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($chambres as $chambre)
                    <tr style="border-top:1px solid #e2e8f0;">
                        <td style="padding:10px 12px; font-weight:600; color:#1a202c;">{{ $chambre->numero }}</td>
                        <td style="padding:10px 12px; color:#1a202c;">{{ $chambre->batiment }}</td>
                        <td style="padding:10px 12px; color:#1a202c;">{{ $chambre->etage }}</td>
                        <td style="padding:10px 12px; color:#1a202c;">{{ $chambre->type_libelle }}</td>
                        <td style="padding:10px 12px; font-weight:600; color:#1a202c;">
                            {{ number_format($chambre->prix_mensuel, 0, ',', ' ') }} FCFA
                        </td>
                        <td style="padding:10px 12px;">
                            @if($chambre->statut === 'disponible')
                                <span style="background:#f0fff4; color:#276749; padding:4px 10px; border-radius:20px; font-size:0.75rem;">🟢 Disponible</span>
                            @elseif($chambre->statut === 'occupee')
                                <span style="background:#fff5f5; color:#c53030; padding:4px 10px; border-radius:20px; font-size:0.75rem;">🔴 Occupée</span>
                            @else
                                <span style="background:#fffaf0; color:#b45309; padding:4px 10px; border-radius:20px; font-size:0.75rem;">🟠 En maintenance</span>
                            @endif
                        </td>
                        <td style="padding:10px 12px;">
    <div style="display:flex; gap:8px;">
        {{-- Bouton modifier --}}
        <a href="{{ route('admin.chambres.edit', $chambre) }}"
           style="padding:5px 12px; background:#1a56db; color:white; border-radius:6px; font-size:0.75rem; text-decoration:none;">
            ✏️ Modifier
        </a>

        {{-- Bouton supprimer uniquement si la chambre n'est pas occupée --}}
        @if($chambre->statut !== 'occupee')
            <form method="POST" action="{{ route('admin.chambres.destroy', $chambre) }}"
                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer la chambre {{ $chambre->numero }} ?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        style="padding:5px 12px; background:#c53030; color:white; border:none; border-radius:6px; font-size:0.75rem; cursor:pointer;">
                    🗑️ Supprimer
                </button>
            </form>
        @else
            {{-- Bouton désactivé si chambre occupée --}}
            <span style="padding:5px 12px; background:#e2e8f0; color:#a0aec0; border-radius:6px; font-size:0.75rem;">
                🔒 Occupée
            </span>
        @endif
    </div>
</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:30px; text-align:center; color:#718096;">
                            Aucune chambre ajoutée pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div style="margin-top:16px;">
            {{ $chambres->links() }}
        </div>
    </div>

@endsection