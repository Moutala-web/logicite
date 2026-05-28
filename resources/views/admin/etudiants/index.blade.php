@extends('layouts.admin')

@section('title', 'Liste des étudiants')

@section('content')

    {{-- Message succès --}}
    @if(session('success'))
        <div style="background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-title" style="display:flex; justify-content:space-between; align-items:center;">
            <span>👨‍🎓 Liste des étudiants autorisés</span>
            <a href="{{ route('admin.etudiants.import') }}"
               style="padding:8px 18px; background:linear-gradient(135deg,#1a56db,#1e429f); color:white; border-radius:8px; font-size:0.8rem; font-weight:500; text-decoration:none;">
                📥 Importer des INE
            </a>
        </div>

        <table style="width:100%; border-collapse:collapse; font-size:0.875rem;">
            <thead>
                <tr style="background:#f7fafc;">
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">INE</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Nom</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Prénom</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Email</th>
                    <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($etudiants as $etudiant)
                    <tr style="border-top:1px solid #e2e8f0;">
                        <td style="padding:10px 12px; font-weight:600; color:#1a202c;">{{ $etudiant->ine }}</td>
                        <td style="padding:10px 12px; color:#1a202c;">{{ $etudiant->nom }}</td>
                        <td style="padding:10px 12px; color:#1a202c;">{{ $etudiant->prenom }}</td>
                        <td style="padding:10px 12px; color:#718096;">{{ $etudiant->email }}</td>
                        <td style="padding:10px 12px;">
                            @if($etudiant->est_inscrit)
                                <span style="background:#f0fff4; color:#276749; padding:4px 10px; border-radius:20px; font-size:0.75rem;">
                                    ✅ Inscrit
                                </span>
                            @else
                                <span style="background:#fffaf0; color:#b45309; padding:4px 10px; border-radius:20px; font-size:0.75rem;">
                                    ⏳ Non inscrit
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:30px; text-align:center; color:#718096;">
                            Aucun étudiant importé pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div style="margin-top:16px;">
            {{ $etudiants->links() }}
        </div>
    </div>

@endsection