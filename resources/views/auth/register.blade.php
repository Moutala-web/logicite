<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogiCité — Créer un compte</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            background: #f8fafc; /* Fond neutre (Slate 50) pour enlever le bleuté global */
        }

        /* Partie gauche — image */
        .left-panel {
            flex: 1;
            background: url('/images/cite.jpeg') center center / cover no-repeat;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px;
        }

        /* Calque de protection sombre et neutre pour que le texte blanc reste lisible */
        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.75));
        }

        .left-panel-content {
            position: relative;
            z-index: 1;
            color: white;
        }

        .left-panel-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .left-panel-content h1 span {
            color: #63B3ED;
        }

        .left-panel-content p {
            font-size: 1rem;
            opacity: 0.9;
            max-width: 400px;
            line-height: 1.6;
        }

        .badges {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .badge {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.4);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            backdrop-filter: blur(4px); /* Petit effet de flou moderne sous les badges */
        }

        /* Partie droite — formulaire */
        .right-panel {
            width: 480px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 45px;
            box-shadow: -5px 0 30px rgba(0,0,0,0.05);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 35px;
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #1a56db, #1e429f);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e429f;
        }

        .logo-text span {
            color: #63B3ED;
        }

        .form-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 6px;
        }

        .form-subtitle {
            font-size: 0.875rem;
            color: #718096;
            margin-bottom: 28px;
        }

        /* Message succès */
        .alert-success {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            color: #276749;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #2d3748;
            margin-bottom: 6px;
        }

        .form-group label span {
            color: #e53e3e;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            width: 18px;
            height: 18px;
        }

        .form-group input {
            width: 100%;
            padding: 11px 14px 11px 42px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #2d3748;
            transition: all 0.2s;
            background: #f7fafc;
        }

        .form-group input:focus {
            outline: none;
            border-color: #1a56db;
            background: white;
            box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.1);
        }

        .form-group input.error {
            border-color: #fc8181;
            background: #fff5f5;
        }

        .error-msg {
            color: #e53e3e;
            font-size: 0.78rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #1a56db, #1e429f);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
            letter-spacing: 0.3px;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #1e429f, #1a365d);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(26, 86, 219, 0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.875rem;
            color: #718096;
        }

        .login-link a {
            color: #1a56db;
            font-weight: 500;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .divider {
            height: 1px;
            background: #e2e8f0;
            margin: 20px 0;
        }

        .university-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ebf4ff;
            border: 1px solid #bee3f8;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 20px;
        }

        .university-badge svg {
            color: #1a56db;
            flex-shrink: 0;
        }

        .university-badge p {
            font-size: 0.8rem;
            color: #2c5282;
            line-height: 1.4;
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 30px 24px; }
        }
    </style>
</head>
<body>

    <div class="left-panel">
        <div class="left-panel-content">
            <h1>Logi<span>Cité</span></h1>
            <p>Plateforme numérique de gestion des résidences universitaires de l'Université Thomas Sankara.</p>
            <div class="badges">
                <span class="badge">🏠固定 Attribution des chambres</span>
                <span class="badge">💳 Paiements en ligne</span>
                <span class="badge">🔔 Suivi en temps réel</span>
            </div>
        </div>
    </div>

    <div class="right-panel">

        <div class="logo">
            <div class="logo-icon">L</div>
            <div class="logo-text">Logi<span>Cité</span></div>
        </div>

        <h2 class="form-title">Créer un compte</h2>
        <p class="form-subtitle">Renseignez vos identifiants universitaires pour vous inscrire.</p>

        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        <div class="university-badge">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20A10 10 0 0012 2z"/>
            </svg>
            <p>Seuls les étudiants enregistrés à l'Université Thomas Sankara peuvent créer un compte.</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label>Numéro INE <span>*</span></label>
                <div class="input-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c0 1.1.9 2 2 2h2a2 2 0 002-2" />
                    </svg>
                    <input type="text"
                           name="ine"
                           value="{{ old('ine') }}"
                           placeholder="Ex: INE001"
                           class="{{ $errors->has('ine') ? 'error' : '' }}"
                           required />
                </div>
                @error('ine')
                    <div class="error-msg">⚠ {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Adresse email universitaire <span>*</span></label>
                <div class="input-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="exemple@uts.bf"
                           class="{{ $errors->has('email') ? 'error' : '' }}"
                           required />
                </div>
                @error('email')
                    <div class="error-msg">⚠ {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Mot de passe <span>*</span></label>
                <div class="input-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <input type="password"
                           name="password"
                           placeholder="Minimum 8 caractères"
                           class="{{ $errors->has('password') ? 'error' : '' }}"
                           required />
                </div>
                @error('password')
                    <div class="error-msg">⚠ {{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe <span>*</span></label>
                <div class="input-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <input type="password"
                           name="password_confirmation"
                           placeholder="Répétez votre mot de passe"
                           required />
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Créer mon compte →
            </button>
        </form>

        <div class="divider"></div>

        <div class="login-link">
            Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a>
        </div>

    </div>

</body>
</html>