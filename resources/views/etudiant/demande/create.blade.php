@extends('layouts.etudiant')

@section('title', 'Faire une demande de chambre')

@section('content')

    {{-- Informations sur la campagne --}}
    <div style="background:linear-gradient(135deg,#1a56db,#1e429f); border-radius:12px; padding:20px; margin-bottom:24px; color:white;">
        <h3 style="font-size:1rem; font-weight:600; margin-bottom:6px;">📅 Campagne en cours</h3>
        <p style="font-size:0.875rem; opacity:0.9;">Année universitaire : <strong>{{ $campagne->annee_universitaire }}</strong></p>
        <p style="font-size:0.875rem; opacity:0.9;">
            Du <strong>{{ $campagne->date_debut->format('d/m/Y') }}</strong>
            au <strong>{{ $campagne->date_fin->format('d/m/Y') }}</strong>
        </p>
    </div>

    <div class="card">
        <div class="card-title">📋 Formulaire de demande de chambre</div>

        {{-- Information importante --}}
        <div style="background:#ebf4ff; border:1px solid #bee3f8; border-radius:8px; padding:14px; margin-bottom:24px;">
            <p style="font-size:0.875rem; color:#2c5282;">
                ℹ️ <strong>Important :</strong> Vous ne pouvez soumettre qu'une seule demande par campagne.
                La chambre sera attribuée par l'administration selon les disponibilités.
            </p>
        </div>

        <form method="POST" action="{{ route('etudiant.demande.store') }}">
            @csrf

            {{-- Section 1 : Type de chambre --}}
            <p style="font-size:0.9rem; font-weight:600; color:#1a56db; margin-bottom:16px; padding-bottom:8px; border-bottom:2px solid #ebf4ff;">
                🛏️ Type de chambre souhaité
            </p>

            <div style="display:flex; gap:12px; margin-bottom:24px; flex-wrap:wrap;">
                <label style="flex:1; min-width:200px; display:flex; align-items:flex-start; gap:12px; padding:16px; border:1.5px solid #e2e8f0; border-radius:8px; cursor:pointer;">
                    <input type="radio" name="type_chambre_souhaite" value="unique"
                           {{ old('type_chambre_souhaite') === 'unique' ? 'checked' : '' }}
                           style="margin-top:3px;" />
                    <div>
                        <p style="font-weight:600; color:#1a202c; margin-bottom:4px;">🛏️ Chambre unique</p>
                        <p style="font-size:0.8rem; color:#718096;">Chambre individuelle pour 1 personne</p>
                    </div>
                </label>
                <label style="flex:1; min-width:200px; display:flex; align-items:flex-start; gap:12px; padding:16px; border:1.5px solid #e2e8f0; border-radius:8px; cursor:pointer;">
                    <input type="radio" name="type_chambre_souhaite" value="quadruple"
                           {{ old('type_chambre_souhaite') === 'quadruple' ? 'checked' : '' }}
                           style="margin-top:3px;" />
                    <div>
                        <p style="font-weight:600; color:#1a202c; margin-bottom:4px;">🛏️🛏️🛏️🛏️ Chambre à 4 personnes</p>
                        <p style="font-size:0.8rem; color:#718096;">Chambre partagée pour 4 personnes</p>
                    </div>
                </label>
            </div>
            @error('type_chambre_souhaite')
                <p style="color:#e53e3e; font-size:0.78rem; margin-top:-16px; margin-bottom:16px;">⚠ {{ $message }}</p>
            @enderror

            {{-- Section 2 : Informations personnelles --}}
            <p style="font-size:0.9rem; font-weight:600; color:#1a56db; margin-bottom:16px; padding-bottom:8px; border-bottom:2px solid #ebf4ff;">
                👤 Informations personnelles
            </p>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:24px;">

                {{-- Province d'origine --}}
                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Province d'origine <span style="color:#e53e3e;">*</span>
                    </label>
                    <input type="text"
                           name="province_origine"
                           value="{{ old('province_origine') }}"
                           placeholder="Ex: Kadiogo"
                           style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                           required />
                    @error('province_origine')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>

                {{-- Situation familiale --}}
                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Situation familiale <span style="color:#e53e3e;">*</span>
                    </label>
                    <select name="situation_familiale"
                            style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                            required>
                        <option value="">-- Choisir --</option>
                        <option value="orphelin" {{ old('situation_familiale') === 'orphelin' ? 'selected' : '' }}>Orphelin</option>
                        <option value="enfant_fonctionnaire" {{ old('situation_familiale') === 'enfant_fonctionnaire' ? 'selected' : '' }}>Enfant de fonctionnaire</option>
                        <option value="boursier" {{ old('situation_familiale') === 'boursier' ? 'selected' : '' }}>Étudiant boursier</option>
                        <option value="autre" {{ old('situation_familiale') === 'autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                    @error('situation_familiale')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>

                {{-- Distance domicile-université --}}
                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Distance domicile - université <span style="color:#e53e3e;">*</span>
                    </label>
                    <select name="distance_domicile"
                            style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                            required>
                        <option value="">-- Choisir --</option>
                        <option value="moins_5km" {{ old('distance_domicile') === 'moins_5km' ? 'selected' : '' }}>Moins de 5 km</option>
                        <option value="entre_5_20km" {{ old('distance_domicile') === 'entre_5_20km' ? 'selected' : '' }}>Entre 5 et 20 km</option>
                        <option value="plus_50km" {{ old('distance_domicile') === 'plus_50km' ? 'selected' : '' }}>Plus de 50 km</option>
                        <option value="plus_100km" {{ old('distance_domicile') === 'plus_100km' ? 'selected' : '' }}>Plus de 1000 km</option>

                    </select>
                    @error('distance_domicile')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Section 3 : Informations académiques --}}
            <p style="font-size:0.9rem; font-weight:600; color:#1a56db; margin-bottom:16px; padding-bottom:8px; border-bottom:2px solid #ebf4ff;">
                🎓 Informations académiques
            </p>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:24px;">

                {{-- Filière --}}
                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Filière <span style="color:#e53e3e;">*</span>
                    </label>
                    <input type="text"
                           name="filiere"
                           value="{{ old('filiere') }}"
                           placeholder="Ex: Informatique"
                           style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                           required />
                    @error('filiere')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>

                {{-- Niveau --}}
                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Niveau <span style="color:#e53e3e;">*</span>
                    </label>
                    <select name="niveau"
                            style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                            required>
                        <option value="">-- Choisir --</option>
                        <option value="Licence 1" {{ old('niveau') === 'Licence 1' ? 'selected' : '' }}>Licence 1</option>
                        <option value="Licence 2" {{ old('niveau') === 'Licence 2' ? 'selected' : '' }}>Licence 2</option>
                        <option value="Licence 3" {{ old('niveau') === 'Licence 3' ? 'selected' : '' }}>Licence 3</option>
                        <option value="Master 1" {{ old('niveau') === 'Master 1' ? 'selected' : '' }}>Master 1</option>
                        <option value="Master 2" {{ old('niveau') === 'Master 2' ? 'selected' : '' }}>Master 2</option>
                        <option value="Doctorat" {{ old('niveau') === 'Doctorat' ? 'selected' : '' }}>Doctorat</option>
                    </select>
                    @error('niveau')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>

                {{-- Année d'inscription --}}
                <div>
                    <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                        Année d'inscription à l'université <span style="color:#e53e3e;">*</span>
                    </label>
                    <input type="number"
                           name="annee_inscription"
                           value="{{ old('annee_inscription') }}"
                           placeholder="Ex: 2023"
                           min="2000"
                           max="{{ date('Y') }}"
                           style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc;"
                           required />
                    @error('annee_inscription')
                        <p style="color:#e53e3e; font-size:0.78rem; margin-top:5px;">⚠ {{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Observations --}}
            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:0.875rem; font-weight:500; color:#2d3748; margin-bottom:6px;">
                    Observations <span style="color:#718096; font-weight:400;">(optionnel)</span>
                </label>
                <textarea name="observations" rows="3"
                          placeholder="Informations complémentaires pour l'administration..."
                          style="width:100%; padding:11px 14px; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.9rem; background:#f7fafc; resize:vertical;">{{ old('observations') }}</textarea>
            </div>

            <div style="display:flex; gap:12px;">
                <button type="submit"
                        style="padding:10px 24px; background:linear-gradient(135deg,#1a56db,#1e429f); color:white; border:none; border-radius:8px; font-size:0.875rem; font-weight:600; cursor:pointer;">
                    Soumettre ma demande →
                </button>
                <a href="{{ route('etudiant.dashboard') }}"
                   style="padding:10px 24px; background:#e2e8f0; color:#4a5568; border-radius:8px; font-size:0.875rem; font-weight:500; text-decoration:none;">
                    Annuler
                </a>
            </div>
        </form>
    </div>

@endsection