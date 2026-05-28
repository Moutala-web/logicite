<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogiCité — Mot de passe oublié</title>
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
            align-items: center;
            justify-content: center;
            background: #f8fafc; /* Même fond neutre que connexion/inscription */
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 460px;
            background: white;
            border-radius: 12px;
            padding: 40px 35px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #1a56db, #1e429f);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
        }

        .logo-text {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e429f;
        }

        .logo-text span {
            color: #63B3ED;
        }

        .form-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 10px;
            text-align: center;
        }

        .form-subtitle {
            font-size: 0.875rem;
            color: #718096;
            line-height: 1.6;
            margin-bottom: 25px;
            text-align: center;
        }

        /* Status Session (Message de succès d'envoi du mail) */
        .alert-status {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            color: #276749;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #2d3748;
            margin-bottom: 6px;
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
            font-size: 0.9rem;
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

        .back-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.875rem;
        }

        .back-link a {
            color: #718096;
            text-decoration: none;
            transition: color 0.2s;
        }

        .back-link a:hover {
            color: #1a56db;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="card">
        
        <div class="logo">
            <div class="logo-icon">L</div>
            <div class="logo-text">Logi<span>Cité</span></div>
        </div>

        <h2 class="form-title">Mot de passe oublié ?</h2>
        <p class="form-subtitle">
            Pas de problème. Indiquez votre adresse e-mail universitaire et nous vous enverrons un lien de réinitialisation.
        </p>

        @if (session('status'))
            <div class="alert-status">
                📩 {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group">
                <label for="email">Adresse email universitaire</label>
                <div class="input-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="exemple@uts.bf" 
                           required 
                           autofocus />
                </div>
                @error('email')
                    <div class="error-msg">⚠ {{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-submit">
                Envoyer le lien de réinitialisation
            </button>
        </form>

        <div class="back-link">
            <a href="{{ route('login') }}">← Retour à la connexion</a>
        </div>

    </div>

</body>
</html>