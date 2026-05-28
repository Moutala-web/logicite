@extends('layouts.admin')

@section('title', 'Importer les INE')

@section('content')

    <div class="card">
        <div class="card-title">📥 Importer la liste des étudiants</div>

        {{-- Message succès --}}
        @if(session('success'))
            <div style="background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
                ✅ {{ session('success') }}
            </div>
        @endif

        {{-- Explication --}}
        <div style="background:#ebf4ff; border:1px solid #bee3f8; border-radius:8px; padding:14px; margin-bottom:24px;">
            <p style="font-size:0.875rem; color:#2c5282; margin-bottom:8px;">
                📌 <strong>Format attendu du fichier Excel :</strong>
            </p>
            <p style="font-size:0.8rem; color:#2c5282;">
                La première ligne doit contenir les en-têtes suivants :
            </p>
            <div style="margin-top:10px; display:flex; gap:10px; flex-wrap:wrap;">
                <span style="background:#1a56db; color:white; padding:4px 12px; border-radius:4px; font-size:0.8rem;">Matricule(INE)</span>
                <span style="background:#1a56db; color:white; padding:4px 12px; border-radius:4px; font-size:0.8rem;">Nom</span>
                <span style="background:#1a56db; color:white; padding:4px 12px; border-radius:4px; font-size:0.8rem;">Prenom</span>
                <span style="background:#1a56db; color:white; padding:4px 12px; border-radius:4px; font-size:0.8rem;">Email</span>
            </div>
        </div>

        {{-- Formulaire --}}
        <form method="POST"
              action="{{ route('admin.etudiants.import.store') }}"
              enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom:20px;">
                <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:8px;">
                    Choisir le fichier Excel <span style="color:#e53e3e;">*</span>
                </label>
                <input type="file"
                       name="fichier"
                       accept=".xlsx,.xls"
                       style="width:100%; padding:10px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.875rem; background:#f7fafc;" />
                @error('fichier')
                    <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                @enderror
            </div>

            <div style="display:flex; gap:12px;">
                <button type="submit"
                        style="padding:10px 24px; background:linear-gradient(135deg,#1a56db,#1e429f); color:white; border:none; border-radius:8px; font-size:0.875rem; font-weight:600; cursor:pointer;">
                    📥 Lancer l'import
                </button>
                <a href="{{ route('admin.etudiants.index') }}"
                   style="padding:10px 24px; background:#e2e8f0; color:#4a5568; border-radius:8px; font-size:0.875rem; font-weight:500; text-decoration:none;">
                    Annuler
                </a>
            </div>
        </form>
    </div>

@endsection