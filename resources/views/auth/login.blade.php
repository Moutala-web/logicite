<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogiCité — Connexion</title>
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
            background: #f0f4f8;
        }

        .left-panel {
            flex: 1;
            background: url('/images/cite.jpg') center center / cover no-repeat;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(10, 50, 120, 0.4), rgba(10, 50, 120, 0.85));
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
            opacity: 0.85;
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
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .right-panel {
            width: 480px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 45px;
            box-shadow: -5px 0 30px rgba(0,0,0,0.08);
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

        .alert-success {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            color: #276749;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fff5f5;
            border: 1px solid #fc8181;
            color: #c53030;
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
        }

        .remember-forgot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.875rem;
            color: #4a5568;
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #1a56db;
        }

        .forgot-link {
            font-size: 0.875rem;
            color: #1a56db;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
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
            letter-spacing: 0.3px;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #1e429f, #1a365d);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(26, 86, 219, 0.3);
        }

        .divider {
            height: 1px;
            background: #e2e8f0;
            margin: 20px 0;
        }

        .register-link {
            text-align: center;
            font-size: 0.875rem;
            color: #718096;
        }

        .register-link a {
            color: #1a56db;
            font-weight: 500;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .university-name {
            text-align: center;
            font-size: 0.75rem;
            color: #a0aec0;
            margin-top: 24px;
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 30px 24px; }
        }
    </style>
</head>
<body>

    <!-- Panneau gauche -->
    <div class="left-panel">
        <div class="left-panel-content">
            <h1>Logi<span>Cité</span></h1>
            <p>Plateforme numérique de gestion des résidences universitaires de l'Université Thomas Sankara.</p>
            <div class="badges">
                <span class="badge">🏠 Attribution des chambres</span>
                <span class="badge">💳 Paiements en ligne</span>
                <span class="badge">🔔 Suivi en temps réel</span>
            </div>
        </div>
    </div>

    <!-- Panneau droit -->
    <div class="right-panel">

        <div class="logo">
            <div class="logo-icon">L</div>
            <div class="logo-text">Logi<span>Cité</span></div>
        </div>

        <h2 class="form-title">Bon retour 👋</h2>
        <p class="form-subtitle">Connectez-vous à votre espace personnel LogiCité.</p>

        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">⚠ {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="form-group">
                <label>Adresse email <span>*</span></label>
                <div class="input-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="exemple@uts.bf"
                           class="{{ $errors->has('email') ? 'error' : '' }}"
                           required autofocus />
                </div>
            </div>

            <!-- Mot de passe -->
            <div class="form-group">
                <label>Mot de passe <span>*</span></label>
                <div class="input-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <input type="password"
                           name="password"
                           placeholder="Votre mot de passe"
                           class="{{ $errors->has('password') ? 'error' : '' }}"
                           required />
                </div>
            </div>

            <!-- Remember me + Forgot -->
            <div class="remember-forgot">
                <label class="remember-me">
                    <input type="checkbox" name="remember" />
                    Se souvenir de moi
                </label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-submit">
                Se connecter →
            </button>
        </form>

        <div class="divider"></div>

        <div class="register-link">
            Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a>
        </div>

        <div class="university-name">
            © {{ date('Y') }} Université Thomas Sankara — LogiCité
        </div>

    </div>

</body>
</html>