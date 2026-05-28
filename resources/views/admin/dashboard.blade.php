@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')

    <!-- Stats -->
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon blue">👨‍🎓</div>
            <div class="stat-info">
                <h3>{{ $stats['total_etudiants'] }}</h3>
                <p>Étudiants inscrits</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">🏠</div>
            <div class="stat-info">
                <h3>{{ $stats['total_chambres'] }}</h3>
                <p>Chambres au total</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <h3>{{ $stats['chambres_libres'] }}</h3>
                <p>Chambres disponibles</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">📋</div>
            <div class="stat-info">
                <h3>{{ $stats['total_demandes'] }}</h3>
                <p>Demandes au total</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">⏳</div>
            <div class="stat-info">
                <h3>{{ $stats['demandes_attente'] }}</h3>
                <p>Demandes en attente</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">💳</div>
            <div class="stat-info">
                <h3>{{ $stats['total_paiements'] }}</h3>
                <p>Paiements effectués</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">🔔</div>
            <div class="stat-info">
                <h3>{{ $stats['signalements'] }}</h3>
                <p>Signalements en attente</p>
            </div>
        </div>

    </div>

    <!-- Actions rapides -->
    <div class="card">
        <div class="card-title">⚡ Actions rapides</div>
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
            <a href="{{ route('admin.campagnes.index') }}" style="padding:10px 20px; background:linear-gradient(135deg,#1a56db,#1e429f); color:white; border-radius:8px; text-decoration:none; font-size:0.875rem; font-weight:500;">
                + Nouvelle campagne
            </a>
            <a href="{{ route('admin.chambres.index') }}" style="padding:10px 20px; background:linear-gradient(135deg,#0f6e56,#087f5b); color:white; border-radius:8px; text-decoration:none; font-size:0.875rem; font-weight:500;">
                + Ajouter une chambre
            </a>
            <a href="{{ route('admin.etudiants.import') }}" style="padding:10px 20px; background:linear-gradient(135deg,#b45309,#92400e); color:white; border-radius:8px; text-decoration:none; font-size:0.875rem; font-weight:500;">
                📥 Importer les INE
            </a>
            <a href="#" style="padding:10px 20px; background:linear-gradient(135deg,#6b21a8,#581c87); color:white; border-radius:8px; text-decoration:none; font-size:0.875rem; font-weight:500;">
                📋 Voir les demandes
            </a>
        </div>
    </div>
    {{-- Graphique des demandes des 7 derniers jours --}}
<div class="card">
    <div class="card-title">📊 Demandes des 7 derniers jours</div>
    <canvas id="graphiqueDemandes" height="100"></canvas>
</div>

{{-- Script Chart.js pour le graphique --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('graphiqueDemandes').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Nombre de demandes',
                data: {!! json_encode($data) !!},
                backgroundColor: 'rgba(26, 86, 219, 0.2)',
                borderColor: 'rgba(26, 86, 219, 1)',
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>

    <!-- Informations système -->
    <div class="card">
        <div class="card-title">ℹ️ Informations système</div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px;">
            <div style="background:#f7fafc; border-radius:8px; padding:16px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Application</p>
                <p style="font-size:0.9rem; font-weight:600; color:#1a202c;">LogiCité v1.0</p>
            </div>
            <div style="background:#f7fafc; border-radius:8px; padding:16px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Université</p>
                <p style="font-size:0.9rem; font-weight:600; color:#1a202c;">Université Thomas Sankara</p>
            </div>
            <div style="background:#f7fafc; border-radius:8px; padding:16px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Année universitaire</p>
                <p style="font-size:0.9rem; font-weight:600; color:#1a202c;">2025 — 2026</p>
            </div>
            <div style="background:#f7fafc; border-radius:08px; padding:16px;">
                <p style="font-size:0.75rem; color:#718096; margin-bottom:4px;">Administrateur connecté</p>
                <p style="font-size:0.9rem; font-weight:600; color:#1a202c;">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</p>
            </div>
        </div>
    </div>

@endsection