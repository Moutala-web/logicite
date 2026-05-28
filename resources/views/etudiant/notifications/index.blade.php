@extends('layouts.etudiant')

@section('title', 'Mes notifications')

@section('content')

    <div class="card">
        <div class="card-title">🔔 Mes notifications</div>

        @forelse($notifications as $notification)
            <div style="
                padding: 16px;
                border-radius: 8px;
                margin-bottom: 12px;
                border-left: 4px solid {{ $notification->type === 'success' ? '#0f6e56' : ($notification->type === 'error' ? '#c53030' : '#1a56db') }};
                background: {{ $notification->type === 'success' ? '#f0fff4' : ($notification->type === 'error' ? '#fff5f5' : '#ebf4ff') }};
                {{ $notification->lue ? 'opacity:0.7;' : '' }}
            ">
                <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                    <div style="flex:1;">
                        <p style="font-weight:600; color:#1a202c; margin-bottom:6px; font-size:0.9rem;">
                            {{ $notification->titre }}
                            @if(!$notification->lue)
                                <span style="background:#1a56db; color:white; padding:2px 8px; border-radius:20px; font-size:0.7rem; margin-left:8px;">
                                    Nouveau
                                </span>
                            @endif
                        </p>
                        <p style="color:#4a5568; font-size:0.875rem; line-height:1.5;">
                            {{ $notification->message }}
                        </p>
                    </div>
                    <span style="font-size:0.75rem; color:#718096; margin-left:16px; white-space:nowrap;">
                        {{ $notification->created_at->diffForHumans() }}
                    </span>
                </div>
            </div>
        @empty
            <div style="text-align:center; padding:30px; color:#718096;">
                <p style="font-size:2rem; margin-bottom:10px;">🔔</p>
                <p>Aucune notification pour le moment.</p>
            </div>
        @endforelse

    </div>

@endsection