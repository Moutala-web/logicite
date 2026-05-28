@extends('layouts.admin')

@section('title', 'Ajouter une chambre')

@section('content')

    <div style="max-width:700px; margin:0 auto;">

        <div class="card">
            <div class="card-title">🏠 Ajouter une nouvelle chambre</div>

            <form method="POST" action="{{ route('admin.chambres.store') }}">
                @csrf

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:18px;">

                    {{-- Numéro de la chambre --}}
                    <div>
                        <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                            Numéro <span style="color:#e53e3e;">*</span>
                        </label>
                        <input type="text" name="numero" value="{{ old('numero') }}"
                               placeholder="Ex: A101"
                               style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                               required />
                        @error('numero')
                            <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Bâtiment --}}
                    <div>
                        <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                            Bâtiment <span style="color:#e53e3e;">*</span>
                        </label>
                        <input type="text" name="batiment" value="{{ old('batiment') }}"
                               placeholder="Ex: Bâtiment A"
                               style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                               required />
                        @error('batiment')
                            <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Étage --}}
                    <div>
                        <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                            Étage <span style="color:#e53e3e;">*</span>
                        </label>
                        <input type="number" name="etage" value="{{ old('etage', 0) }}"
                               min="0"
                               style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                               required />
                        @error('etage')
                            <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Type --}}
                    <div>
                        <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                            Type <span style="color:#e53e3e;">*</span>
                        </label>
                        <select name="type"
                                style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                                required>
                            <option value="">-- Choisir --</option>
                            <option value="unique" {{ old('type') === 'unique' ? 'selected' : '' }}>Chambre unique</option>
                            <option value="quadruple" {{ old('type') === 'quadruple' ? 'selected' : '' }}>Chambre à 4 personnes</option>
                        </select>
                        @error('type')
                            <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Prix mensuel --}}
                    <div>
                        <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                            Prix mensuel (FCFA) <span style="color:#e53e3e;">*</span>
                        </label>
                        <input type="number" name="prix_mensuel" value="{{ old('prix_mensuel') }}"
                               placeholder="Ex: 15000"
                               min="0"
                               style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                               required />
                        @error('prix_mensuel')
                            <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Statut --}}
                    <div>
                        <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                            Statut <span style="color:#e53e3e;">*</span>
                        </label>
                        <select name="statut"
                                style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                                required>
                            <option value="disponible" {{ old('statut') === 'disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="occupee" {{ old('statut') === 'occupee' ? 'selected' : '' }}>Occupée</option>
                            <option value="en_maintenance" {{ old('statut') === 'en_maintenance' ? 'selected' : '' }}>En maintenance</option>
                        </select>
                        @error('statut')
                            <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div style="display:flex; gap:12px;">
                    <button type="submit"
                            style="padding:10px 24px; background:linear-gradient(135deg,#1a56db,#1e429f); color:white; border:none; border-radius:8px; font-size:0.875rem; font-weight:600; cursor:pointer;">
                        Ajouter la chambre
                    </button>
                    <a href="{{ route('admin.chambres.index') }}"
                       style="padding:10px 24px; background:#e2e8f0; color:#4a5568; border-radius:8px; font-size:0.875rem; font-weight:500; text-decoration:none;">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection