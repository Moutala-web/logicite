@extends('layouts.admin')

@section('title', 'Modifier la chambre')

@section('content')
<div style="max-width:700px; margin:0 auto;">

    <div class="card">
        <div class="card-title">✏️ Modifier la chambre {{ $chambre->numero }}</div>

        <form method="POST" action="{{ route('admin.chambres.update', $chambre) }}">
            @csrf
            @method('PUT')

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:18px;">

                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Numéro <span style="color:#e53e3e;">*</span>
                    </label>
                    <input type="text" name="numero" value="{{ old('numero', $chambre->numero) }}"
                           style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                           required />
                    @error('numero')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Bâtiment <span style="color:#e53e3e;">*</span>
                    </label>
                    <input type="text" name="batiment" value="{{ old('batiment', $chambre->batiment) }}"
                           style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                           required />
                    @error('batiment')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Étage <span style="color:#e53e3e;">*</span>
                    </label>
                    <input type="number" name="etage" value="{{ old('etage', $chambre->etage) }}"
                           min="0"
                           style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                           required />
                </div>

                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Type <span style="color:#e53e3e;">*</span>
                    </label>
                    <select name="type"
                            style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                            required>
                        <option value="unique" {{ old('type', $chambre->type) === 'unique' ? 'selected' : '' }}>Chambre unique</option>
                        <option value="quadruple" {{ old('type', $chambre->type) === 'quadruple' ? 'selected' : '' }}>Chambre à 4 personnes</option>
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Prix mensuel (FCFA) <span style="color:#e53e3e;">*</span>
                    </label>
                    <input type="number" name="prix_mensuel" value="{{ old('prix_mensuel', $chambre->prix_mensuel) }}"
                           min="0"
                           style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                           required />
                </div>

                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Statut <span style="color:#e53e3e;">*</span>
                    </label>
                    <select name="statut"
                            style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                            required>
                        <option value="disponible" {{ old('statut', $chambre->statut) === 'disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="occupee" {{ old('statut', $chambre->statut) === 'occupee' ? 'selected' : '' }}>Occupée</option>
                        <option value="en_maintenance" {{ old('statut', $chambre->statut) === 'en_maintenance' ? 'selected' : '' }}>En maintenance</option>
                    </select>
                </div>

            </div>

            <div style="display:flex; gap:12px;">
                <button type="submit"
                        style="padding:10px 24px; background:linear-gradient(135deg,#1a56db,#1e429f); color:white; border:none; border-radius:8px; font-size:0.875rem; font-weight:600; cursor:pointer;">
                    Enregistrer les modifications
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