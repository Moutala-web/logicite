@extends('layouts.admin')

@section('title', 'Nouvelle campagne')

@section('content')
<div style="max-width:700px; margin:0 auto;">

    <div class="card">
        <div class="card-title">📅 Créer une nouvelle campagne</div>

        <form method="POST" action="{{ route('admin.campagnes.store') }}">
            @csrf

            <!-- Année universitaire -->
            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                    Année universitaire <span style="color:#e53e3e;">*</span>
                </label>
                <input type="text"
                       name="annee_universitaire"
                       value="{{ old('annee_universitaire') }}"
                       placeholder="Ex: 2025-2026"
                       style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                       required />
                @error('annee_universitaire')
                    <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                @enderror
            </div>

            <!-- Date début et fin -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:18px;">
                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Date de début <span style="color:#e53e3e;">*</span>
                    </label>
                    <input type="date"
                           name="date_debut"
                           value="{{ old('date_debut') }}"
                           style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                           required />
                    @error('date_debut')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Date de fin <span style="color:#e53e3e;">*</span>
                    </label>
                    <input type="date"
                           name="date_fin"
                           value="{{ old('date_fin') }}"
                           style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                           required />
                    @error('date_fin')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                    Description <span style="color:#718096; font-weight:400;">(optionnel)</span>
                </label>
                <textarea name="description"
                          rows="3"
                          placeholder="Informations complémentaires sur la campagne..."
                          style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc; resize:vertical;">{{ old('description') }}</textarea>
            </div>

            <div style="display:flex; gap:12px;">
                <button type="submit"
                        style="padding:10px 24px; background:linear-gradient(135deg,#1a56db,#1e429f); color:white; border:none; border-radius:8px; font-size:0.875rem; font-weight:600; cursor:pointer;">
                    Créer la campagne
                </button>
                <a href="{{ route('admin.campagnes.index') }}"
                   style="padding:10px 24px; background:#e2e8f0; color:#4a5568; border-radius:8px; font-size:0.875rem; font-weight:500; text-decoration:none;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
    </div>

@endsection