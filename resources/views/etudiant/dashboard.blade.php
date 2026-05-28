@extends('layouts.etudiant')

@section('title', 'Mon tableau de bord')

@section('content')

    <!-- Message de bienvenue -->
    <div style="background:linear-gradient(135deg,#1a56db,#1e429f); border-radius:12px; padding:24px; margin-bottom:24px; color:white;">
        <h2 style="font-size:1.3rem; font-weight:600; margin-bottom:6px;">
            Bonjour, {{ auth()->user()->prenom }} 👋
        </h2>
        <p style="opacity:0.85; font-size:0.875rem;">
            Bienvenue sur votre espace personnel LogiCité — Université Thomas Sankara.
        </p>
        <p style="opacity:0.7; font-size:0.8rem; margin-top:6px;">
            INE : {{ auth()->user()->ine }}
        </p>
    </div>

    <!-- Stats -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon orange">📋</div>
            <div class="stat-info">
                <h3>
                    @if($data['demande'])
                        <span class="badge badge-{{ $data['demande']->statut === 'validee' ? 'green' : ($data['demande']->statut === 'refusee' ? 'red' : 'orange') }}">
                            {{ $data['demande']->statut_libelle }}
                        </span>
                    @else
                        <span class="badge badge-blue">Aucune</span>
                    @endif
                </h3>
                <p>Ma demande de chambre</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">💳</div>
            <div class="stat-info">
                <h3>{{ $data['paiements']->count() }}</h3>
                <p>Paiements effectués</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">🔔</div>
            <div class="stat-info">
                <h3>{{ $data['signalements']->count() }}</h3>
                <p>Mes signalements</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">🏠</div>
            <div class="stat-info">
                <h3>
                    @if($data['demande'] && $data['demande']->statut === 'validee' && $data['demande']->chambre)
                        {{ $data['demande']->chambre->numero }}
                    @else
                        —
                    @endif
                </h3>
                <p>Ma chambre</p>
            </div>
        </div>

    </div>

    <!-- Statut de ma demande -->
    <div class="card">
        <div class="card-title">📋 Statut de ma demande d'hébergement</div>

        @if($data['demande'])
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px;">
                <div style="background:#f7fafc; border-radius:8px; padding:16px;">
                    <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Statut</p>
                    <span class="badge badge-{{ $data['demande']->statut === 'validee' ? 'green' : ($data['demande']->statut === 'refusee' ? 'red' : 'orange') }}">
                        {{ $data['demande']->statut_libelle }}
                    </span>
                </div>
                <div style="background:#f7fafc; border-radius:8px; padding:16px;">
                    <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Type demandé</p>
                    <p style="font-size:0.9rem; font-weight:600; color:#1a202c;">{{ $data['demande']->type_chambre_libelle }}</p>
                </div>
                <div style="background:#f7fafc; border-radius:08px; padding:16px;">
                    <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Chambre assignée</p>
                    <p style="font-size:0.9rem; font-weight:600; color:#1a202c;">
                        @if($data['demande']->chambre)
                            {{ $data['demande']->chambre->numero }} — Bât. {{ $data['demande']->chambre->batiment }}
                        @else
                            En attente d'attribution
                        @endif
                    </p>
                </div>
                <div style="background:#f7fafc; border-radius:8px; padding:16px;">
                    <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Date de soumission</p>
                    <p style="font-size:0.9rem; font-weight:600; color:#1a202c;">{{ $data['demande']->created_at->format('d/m/Y') }}</p>
                </div>
            </div>

            @if($data['demande']->statut === 'refusee' && $data['demande']->motif_refus)
                <div style="margin-top:16px; background:#fff5f5; border:1px solid #fc8181; border-radius:8px; padding:14px;">
                    <p style="font-size:0.875rem; color:#c53030;">
                        ❌ <strong>Motif du refus :</strong> {{ $data['demande']->motif_refus }}
                    </p>
                </div>
            @endif

            @if($data['demande']->statut === 'validee')
                <div style="margin-top:16px;">
                    <a href="#" style="padding:10px 20px; background:linear-gradient(135deg,#0f6e56,#087f5b); color:white; border-radius:8px; text-decoration:none; font-size:0.875rem; font-weight:500;">
                        💳 Payer mon loyer
                    </a>
                </div>
            @endif

        @else
            <div style="text-align:center; padding:30px; color:#718096;">
                <p style="font-size:2rem; margin-bottom:10px;">📭</p>
                <p style="font-size:0.9rem; margin-bottom:16px;">Vous n'avez pas encore soumis de demande d'hébergement.</p>
                <a href="{{ route('etudiant.demande.create') }}" style="...">
                    Faire une demande
                </a>
            </div>
        @endif
    </div>

    <!-- Derniers paiements -->
    <div class="card">
        <div class="card-title">💳 Mes derniers paiements</div>

        @if($data['paiements']->count() > 0)
            <table style="width:100%; border-collapse:collapse; font-size:0.875rem;">
                <thead>
                    <tr style="background:#f7fafc;">
                        <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Référence</th>
                        <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Mois</th>
                        <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Montant</th>
                        <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Statut</th>
                        <th style="padding:10px 12px; text-align:left; color:#718096; font-weight:500;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['paiements'] as $paiement)
                        <tr style="border-top:1px solid #e2e8f0;">
                            <td style="padding:10px 12px; color:#1a202c;">{{ $paiement->reference }}</td>
                            <td style="padding:10px 12px; color:#1a202c;">{{ $paiement->mois_concerne }}</td>
                            <td style="padding:10px 12px; font-weight:600; color:#1a202c;">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                            <td style="padding:10px 12px;">
                                <span class="badge badge-{{ $paiement->statut === 'paye' ? 'green' : ($paiement->statut === 'echoue' ? 'red' : 'orange') }}">
                                    {{ $paiement->statut_libelle }}
                                </span>
                            </td>
                            <td style="padding:10px 12px; color:#718096;">{{ $paiement->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align:center; padding:20px; color:#718096;">
                <p>Aucun paiement enregistré pour le moment.</p>
            </div>
        @endif
    </div>

@endsection