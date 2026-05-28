@extends('layouts.admin')

@section('title', 'Détails de la demande')

@section('content')
<div style="max-width:700px; margin:0 auto;">


    @if(session('success'))
        <div style="background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Informations de l'étudiant --}}
    <div class="card">
        <div class="card-title">👤 Informations de l'étudiant</div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px;">
            <div style="background:#f7fafc; border-radius:8px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Nom complet</p>
                <p style="font-weight:600; color:#1a202c;">{{ $demande->user->prenom }} {{ $demande->user->nom }}</p>
            </div>
            <div style="background:#f7fafc; border-radius:8px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">INE</p>
                <p style="font-weight:600; color:#1a202c;">{{ $demande->user->ine }}</p>
            </div>
            <div style="background:#f7fafc; border-radius:8px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Email</p>
                <p style="font-weight:600; color:#1a202c;">{{ $demande->user->email }}</p>
            </div>
            <div style="background:#f7fafc; border-radius:8px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Province d'origine</p>
                <p style="font-weight:600; color:#1a202c;">{{ $demande->province_origine }}</p>
            </div>
            <div style="background:#f7fafc; border-radius:8px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Situation familiale</p>
                <p style="font-weight:600; color:#1a202c;">{{ $demande->situation_familiale_libelle }}</p>
            </div>
            <div style="background:#f7fafc; border-radius:08px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Distance domicile</p>
                <p style="font-weight:600; color:#1a202c;">{{ $demande->distance_domicile_libelle }}</p>
            </div>
        </div>
    </div>

    {{-- Informations académiques --}}
    <div class="card">
        <div class="card-title">🎓 Informations académiques</div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px;">
            <div style="background:#f7fafc; border-radius:8px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Filière</p>
                <p style="font-weight:600; color:#1a202c;">{{ $demande->filiere }}</p>
            </div>
            <div style="background:#f7fafc; border-radius:8px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Niveau</p>
                <p style="font-weight:600; color:#1a202c;">{{ $demande->niveau }}</p>
            </div>
            <div style="background:#f7fafc; border-radius:8px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Année d'inscription</p>
                <p style="font-weight:600; color:#1a202c;">{{ $demande->annee_inscription }}</p>
            </div>
            <div style="background:#f7fafc; border-radius:8px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Type chambre souhaité</p>
                <p style="font-weight:600; color:#1a202c;">{{ $demande->type_chambre_libelle }}</p>
            </div>
        </div>

        @if($demande->observations)
            <div style="margin-top:16px; background:#f7fafc; border-radius:8px; padding:14px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Observations</p>
                <p style="color:#1a202c;">{{ $demande->observations }}</p>
            </div>
        @endif
    </div>

    {{-- Actions selon le statut --}}
    @if($demande->statut === 'en_attente')

        {{-- Formulaire de validation --}}
        <div class="card">
            <div class="card-title">✅ Valider la demande</div>

            @if($chambresDisponibles->count() > 0)
                <form method="POST" action="{{ route('admin.demandes.valider', $demande) }}">
                    @csrf @method('PUT')

                    <div style="margin-bottom:16px;">
                        <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                            Choisir une chambre disponible <span style="color:#e53e3e;">*</span>
                        </label>
                        <select name="chambre_id"
                                style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                                required>
                            <option value="">-- Choisir une chambre --</option>
                            @foreach($chambresDisponibles as $chambre)
                                <option value="{{ $chambre->id }}">
                                    Chambre {{ $chambre->numero }} — Bât. {{ $chambre->batiment }} — Étage {{ $chambre->etage }} — {{ number_format($chambre->prix_mensuel, 0, ',', ' ') }} FCFA/mois
                                </option>
                            @endforeach
                        </select>
                        @error('chambre_id')
                            <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            style="padding:10px 24px; background:linear-gradient(135deg,#0f6e56,#087f5b); color:white; border:none; border-radius:8px; font-size:0.875rem; font-weight:600; cursor:pointer;">
                        ✅ Valider et assigner la chambre
                    </button>
                </form>
            @else
                <div style="background:#fff5f5; border:1px solid #fc8181; border-radius:8px; padding:14px;">
                    <p style="color:#c53030; font-size:0.875rem;">
                        ❌ Aucune chambre de type <strong>{{ $demande->type_chambre_libelle }}</strong> n'est disponible pour le moment.
                    </p>
                </div>
            @endif
        </div>

        {{-- Formulaire de refus --}}
        <div class="card">
            <div class="card-title">❌ Refuser la demande</div>

            <form method="POST" action="{{ route('admin.demandes.refuser', $demande) }}">
                @csrf @method('PUT')

                <div style="margin-bottom:16px;">
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Motif du refus <span style="color:#e53e3e;">*</span>
                    </label>
                    <textarea name="motif_refus" rows="3"
                              placeholder="Expliquez la raison du refus..."
                              style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc; resize:vertical;"
                              required>{{ old('motif_refus') }}</textarea>
                    @error('motif_refus')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        style="padding:10px 24px; background:linear-gradient(135deg,#c53030,#9b2c2c); color:white; border:none; border-radius:8px; font-size:0.875rem; font-weight:600; cursor:pointer;">
                    ❌ Refuser la demande
                </button>
            </form>
        </div>

    @elseif($demande->statut === 'validee')
        <div style="background:#f0fff4; border:1px solid #9ae6b4; border-radius:8px; padding:16px; margin-bottom:20px;">
            <p style="color:#276749; font-weight:600;">✅ Demande validée</p>
            <p style="color:#276749; font-size:0.875rem; margin-top:4px;">
                Chambre assignée : <strong>{{ $demande->chambre->numero }}</strong> — Bâtiment {{ $demande->chambre->batiment }}
            </p>
        </div>
    @else
        <div style="background:#fff5f5; border:1px solid #fc8181; border-radius:8px; padding:16px; margin-bottom:20px;">
            <p style="color:#c53030; font-weight:600;">❌ Demande refusée</p>
            <p style="color:#c53030; font-size:0.875rem; margin-top:4px;">
                Motif : {{ $demande->motif_refus }}
            </p>
        </div>
    @endif

    <a href="{{ route('admin.demandes.index') }}"
       style="display:inline-block; padding:10px 24px; background:#e2e8f0; color:#4a5568; border-radius:8px; font-size:0.875rem; font-weight:500; text-decoration:none;">
        ← Retour à la liste
    </a>
    </div>

@endsection