<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogiCité — Étudiant</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }

        body { display:flex; min-height:100vh; background:#f0f4f8; }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1a365d 0%, #1e429f 100%);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            height: 100vh;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 4px;
        }

        .sidebar-logo {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-logo h1 {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .sidebar-logo h1 span { color: #63B3ED; }

        .sidebar-logo p {
            color: rgba(255,255,255,0.6);
            font-size: 0.75rem;
            margin-top: 4px;
        }

        .sidebar-menu {
            padding: 20px 0;
            flex: 1;
        }

        .menu-label {
            padding: 5px 20px;
            font-size: 0.7rem;
            color: rgba(255,255,255,0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 6px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 20px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: #63B3ED;
        }

        .menu-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .etudiant-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .etudiant-avatar {
            width: 36px;
            height: 36px;
            background: #63B3ED;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .etudiant-name {
            color: white;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .etudiant-ine {
            color: rgba(255,255,255,0.5);
            font-size: 0.75rem;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 9px 14px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            color: white;
            font-size: 0.8rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-logout:hover { background: rgba(255,255,255,0.2); }

        /* MAIN */
        .main {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: white;
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1a202c;
        }

        .topbar-date {
            font-size: 0.8rem;
            color: #718096;
        }

        .content {
            padding: 28px;
            flex: 1;
        }

        /* CARDS */
        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 16px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .stat-icon.blue   { background: #ebf4ff; }
        .stat-icon.green  { background: #f0fff4; }
        .stat-icon.orange { background: #fffaf0; }
        .stat-icon.red    { background: #fff5f5; }

        .stat-info h3 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a202c;
            line-height: 1;
        }

        .stat-info p {
            font-size: 0.8rem;
            color: #718096;
            margin-top: 4px;
        }

        /* BADGE STATUT */
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-orange { background:#fffaf0; color:#b45309; }
        .badge-green  { background:#f0fff4; color:#276749; }
        .badge-red    { background:#fff5f5; color:#c53030; }
        .badge-blue   { background:#ebf4ff; color:#1a56db; }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
       <div class="sidebar-logo">
    <h1 style="text-align:center;">Logi<span>Cité</span></h1>
    <p style="text-align:center;">Espace Étudiant</p>

    {{-- Photo de profil --}}
    <div style="margin-top:12px; display:flex; flex-direction:column; align-items:center; gap:8px;">

        <div style="width:65px; height:65px; border-radius:50%; border:3px solid rgba(255,255,255,0.5); overflow:hidden; flex-shrink:0;">
            @if(auth()->user()->photo)
                <img src="{{ asset('storage/photos/' . auth()->user()->photo) }}"
                     alt="Photo"
                     style="width:100%; height:100%; object-fit:cover;" />
            @else
                <div style="width:100%; height:100%; background:rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center; font-size:1.5rem; font-weight:700; color:white;">
                    {{ strtoupper(substr(auth()->user()->prenom, 0, 1)) }}
                </div>
            @endif
        </div>
        <div style="text-align:center;">
            <p style="color:white; font-size:0.875rem; font-weight:600; margin-bottom:2px;">
                {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
            </p>
            <p style="color:rgba(255,255,255,0.5); font-size:0.72rem;">
                {{ auth()->user()->ine }}
            </p>
        </div>
    </div>
</div>

        <nav class="sidebar-menu">
            <div class="menu-label">Mon espace</div>
            <a href="{{ route('etudiant.dashboard') }}" class="menu-item {{ request()->routeIs('etudiant.dashboard') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Tableau de bord
            </a>

            <div class="menu-label">Hébergement</div>
            <a href="{{ route('etudiant.demande.create') }}" class="menu-item {{ request()->routeIs('etudiant.demande*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Ma demande
            </a>
            <a href="#" class="menu-item {{ request()->routeIs('etudiant.paiements*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Mes paiements
            </a>
            <a href="#" class="menu-item {{ request()->routeIs('etudiant.readmission*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Réadmission
            </a>
            <a href="#" class="menu-item {{ request()->routeIs('etudiant.signalements*') ? 'active' : '' }}">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Signalements
            </a>
            <div class="menu-label">Mon compte</div>
            <a href="{{ route('etudiant.notifications.index') }}" class="menu-item {{ request()->routeIs('etudiant.notifications*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            Notifications
            @php $nonLues = auth()->user()->notificationsNonLues()->count(); @endphp
            @if($nonLues > 0)
            <span style="background:#e53e3e; color:white; padding:2px 7px; border-radius:20px; font-size:0.7rem; margin-left:auto;">
            {{ $nonLues }}
            </span>
                @endif
        </a>
        <a href="{{ route('etudiant.profil.index') }}" class="menu-item {{ request()->routeIs('etudiant.profil*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Mon profil
        </a>
        </nav>

       <div class="sidebar-footer">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" width="16" height="16">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Se déconnecter
        </button>
    </form>
</div>
    </div>

    <!-- MAIN -->
    <div class="main">
        <div class="topbar">
            <div class="topbar-title">@yield('title', 'Tableau de bord')</div>
            <div class="topbar-date">{{ now()->format('d/m/Y') }}</div>
        </div>

        <div class="content">
            @yield('content')
        </div>
    </div>

</body>
</html>