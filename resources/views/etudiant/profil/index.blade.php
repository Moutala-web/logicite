@extends('layouts.etudiant')

@section('title', 'Mon profil')

@section('content')

    @if(session('success'))
        <div style="background:#f0fff4; border:1px solid #9ae6b4; color:#276749; padding:12px 16px; border-radius:8px; margin-bottom:20px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- En-tête profil --}}
    <div style="background:linear-gradient(135deg,#1a56db,#1e429f); border-radius:12px; padding:24px; margin-bottom:24px; color:white; display:flex; align-items:center; gap:20px;">
        
        {{-- Photo de profil --}}
        <div style="position:relative;">
            @if($user->photo)
                <img src="{{ asset('storage/photos/' . $user->photo) }}"
                     alt="Photo de profil"
                     style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:3px solid white;" />
            @else
                <div style="width:80px; height:80px; border-radius:50%; background:rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center; border:3px solid white; font-size:2rem; font-weight:700;">
                    {{ strtoupper(substr($user->prenom, 0, 1)) }}
                </div>
            @endif
        </div>

        <div>
            <h2 style="font-size:1.3rem; font-weight:700; margin-bottom:4px;">
                {{ $user->prenom }} {{ $user->nom }}
            </h2>
            <p style="opacity:0.85; font-size:0.875rem;">INE : {{ $user->ine }}</p>
            <p style="opacity:0.75; font-size:0.8rem;">{{ $user->email }}</p>
        </div>
    </div>

    {{-- Modifier photo et téléphone --}}
    <div class="card">
        <div class="card-title">📸 Modifier mes informations</div>

        <form method="POST"
              action="{{ route('etudiant.profil.update') }}"
              enctype="multipart/form-data">
            @csrf

            {{-- Photo de profil --}}
            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                    Photo de profil
                </label>
                @if($user->photo)
                    <div style="margin-bottom:10px;">
                        <img src="{{ asset('storage/photos/' . $user->photo) }}"
                             alt="Photo actuelle"
                             style="width:60px; height:60px; border-radius:50%; object-fit:cover; border:2px solid #e2e8f0;" />
                        <p style="font-size:0.75rem; color:#718096; margin-top:4px;">Photo actuelle</p>
                    </div>
                @endif
                <input type="file"
                       name="photo"
                       accept="image/jpeg,image/png,image/jpg"
                       style="width:100%; padding:10px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.875rem; background:#f7fafc;" />
                <p style="font-size:0.75rem; color:#718096; margin-top:4px;">Formats acceptés : JPG, PNG. Taille max : 2 MB</p>
                @error('photo')
                    <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                @enderror
            </div>

            {{-- Téléphone --}}
            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                    Numéro de téléphone
                </label>
                <input type="text"
                       name="telephone"
                       value="{{ old('telephone', $user->telephone) }}"
                       placeholder="Ex: 70000000"
                       style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;" />
                @error('telephone')
                    <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    style="padding:10px 24px; background:linear-gradient(135deg,#1a56db,#1e429f); color:white; border:none; border-radius:8px; font-size:0.875rem; font-weight:600; cursor:pointer;">
                💾 Enregistrer les modifications
            </button>
        </form>
    </div>

    {{-- Changer mot de passe --}}
    <div class="card">
        <div class="card-title">🔒 Changer mon mot de passe</div>

        <form method="POST" action="{{ route('etudiant.profil.password') }}">
            @csrf

            {{-- Ancien mot de passe --}}
            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                    Ancien mot de passe <span style="color:#e53e3e;">*</span>
                </label>
                <input type="password"
                       name="ancien_password"
                       placeholder="Votre mot de passe actuel"
                       style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                       required />
                @error('ancien_password')
                    <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                @enderror
            </div>

            {{-- Nouveau mot de passe --}}
            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                    Nouveau mot de passe <span style="color:#e53e3e;">*</span>
                </label>
                <input type="password"
                       name="password"
                       placeholder="Minimum 8 caractères"
                       style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                       required />
                @error('password')
                    <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmation nouveau mot de passe --}}
            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                    Confirmer le nouveau mot de passe <span style="color:#e53e3e;">*</span>
                </label>
                <input type="password"
                       name="password_confirmation"
                       placeholder="Répétez le nouveau mot de passe"
                       style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                       required />
            </div>

            <button type="submit"
                    style="padding:10px 24px; background:linear-gradient(135deg,#0f6e56,#087f5b); color:white; border:none; border-radius:8px; font-size:0.875rem; font-weight:600; cursor:pointer;">
                🔒 Changer le mot de passe
            </button>
        </form>
    </div>

@endsection