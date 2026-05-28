@extends('layouts.admin')

@section('title', 'Gestion des demandes')

@section('content')

    @if(session('success'))
        <div style="background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-title">📋 Liste des demandes</div>

        <table style="width:100%; border-collapse:collapse; font-size:0.875rem;">
            <thead>
                <tr style="background:#f7fafc;">
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Étudiant</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">INE</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Type souhaité</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Niveau</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Statut</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Date</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($demandes as $demande)
                    <tr style="border-top:1px solid #e2e8f0;">
                        <td style="padding:10px 12px; font-weight:600; color:#1a202c;">
                            {{ $demande->user->prenom }} {{ $demande->user->nom }}
                        </td>
                        <td style="padding:10px 12px; color:#718096;">{{ $demande->user->ine }}</td>
                        <td style="padding:10px 12px; color:#1a202c;">{{ $demande->type_chambre_libelle }}</td>
                        <td style="padding:10px 12px; color:#1a202c;">{{ $demande->niveau }}</td>
                        <td style="padding:10px 12px;">
                            @if($demande->statut === 'en_attente')
                                <span style="background:#fffaf0; color:#b45309; padding:4px 10px; border-radius:20px; font-size:0.75rem;">⏳ En attente</span>
                            @elseif($demande->statut === 'validee')
                                <span style="background:#f0fff4; color:#276749; padding:4px 10px; border-radius:20px; font-size:0.75rem;">✅ Validée</span>
                            @else
                                <span style="background:#fff5f5; color:#c53030; padding:4px 10px; border-radius:20px; font-size:0.75rem;">❌ Refusée</span>
                            @endif
                        </td>
                        <td style="padding:10px 12px; color:#718096;">{{ $demande->created_at->format('d/m/Y') }}</td>
                        <td style="padding:10px 12px;">
                            <a href="{{ route('admin.demandes.show', $demande) }}"
                               style="padding:5px 12px; background:#1a56db; color:white; border-radius:6px; font-size:0.75rem; text-decoration:none;">
                                👁️ Voir
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:30px; text-align:center; color:#718096;">
                            Aucune demande soumise pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">
            {{ $demandes->links() }}
        </div>
    </div>

@endsection