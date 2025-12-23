@extends('layouts.app')

@section('content')

{{-- 1. HEADER DASHBOARD --}}
<div class="dashboard-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px;">
    <div style="flex: 1;">
        <h1 style="margin: 0; font-size: 24px; font-weight: 700; color: #111827;">Dashboard</h1>
        <p style="margin: 5px 0 0; color: #6b7280; font-size: 14px;">
            Welcome back, {{ auth()->user()->name }}! 
            <span style="background: #f3f4f6; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; color: #4b5563; margin-left: 8px; text-transform: uppercase;">
                {{ auth()->user()->role }}
            </span>
        </p>
    </div>

    @if(in_array(auth()->user()->role, ['lecturer', 'admin']))
        <div style="flex-shrink: 0;">
            <a href="{{ route('announcements.create') }}" class="btn btn-primary" 
               style="padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; width: auto; min-width: max-content;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Create New Announcement
            </a>
        </div>
    @endif
</div>

{{-- 2. GRID STATISTIK --}}
{{-- Saya tambahkan style display grid disini agar layout SEJAJAR secara paksa --}}
<div class="dashboard-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px;">
    
    {{-- SEMUA ROLE --}}
    <div class="stats-card" style="border-left: 4px solid #3b82f6; background: #fff; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <div class="stats-icon" style="background: #eff6ff; color: #3b82f6; padding: 10px; border-radius: 10px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            </svg>
        </div>
        <div class="stats-info">
            <h3 class="stats-value" style="margin: 0; font-size: 20px;">{{ \App\Models\Announcement::count() }}</h3>
            <p class="stats-label" style="margin: 0; font-size: 13px; color: #6b7280;">Global Announcements</p>
        </div>
    </div>

    {{-- LOGIKA ADMIN --}}
    @if(auth()->user()->role === 'admin')
        <div class="stats-card" style="border-left: 4px solid #10b981; background: #fff; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="stats-icon" style="background: #dcfce7; color: #10b981; padding: 10px; border-radius: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle>
                </svg>
            </div>
            <div class="stats-info">
                <h3 class="stats-value" style="margin: 0;">{{ \App\Models\User::where('role', 'student')->count() }}</h3>
                <p class="stats-label" style="margin: 0;">Total Students</p>
            </div>
        </div>

        <div class="stats-card" style="border-left: 4px solid #f59e0b; background: #fff; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="stats-icon" style="background: #fef3c7; color: #f59e0b; padding: 10px; border-radius: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline>
                </svg>
            </div>
            <div class="stats-info">
                <h3 class="stats-value" style="margin: 0;">{{ \App\Models\User::where('role', 'lecturer')->count() }}</h3>
                <p class="stats-label" style="margin: 0;">Total Lecturers</p>
            </div>
        </div>

        <div class="stats-card" style="border-left: 4px solid #ef4444; background: #fff; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="stats-icon" style="background: #fee2e2; color: #ef4444; padding: 10px; border-radius: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
            </div>
            <div class="stats-info">
                <h3 class="stats-value" style="margin: 0;">{{ \App\Models\User::where('role', 'admin')->count() }}</h3>
                <p class="stats-label" style="margin: 0;">System Admins</p>
            </div>
        </div>

    {{-- LOGIKA LECTURER --}}
    @elseif(auth()->user()->role === 'lecturer')
        @php
            $myIds = \App\Models\Announcement::where('user_id', auth()->id())->pluck('id');
        @endphp
        <div class="stats-card" style="border-left: 4px solid #6366f1; background: #fff; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="stats-icon" style="background: #eef2ff; color: #6366f1; padding: 10px; border-radius: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
            </div>
            <div class="stats-info">
                <h3 class="stats-value" style="margin: 0;">{{ $myIds->count() }}</h3>
                <p class="stats-label" style="margin: 0;">Announcements Posted</p>
            </div>
        </div>

        <div class="stats-card" style="border-left: 4px solid #f43f5e; background: #fff; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="stats-icon" style="background: #fff1f2; color: #f43f5e; padding: 10px; border-radius: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </div>
            <div class="stats-info">
                <h3 class="stats-value" style="margin: 0;">{{ \App\Models\AnnouncementLike::whereIn('announcement_id', $myIds)->count() }}</h3>
                <p class="stats-label" style="margin: 0;">Likes Received</p>
            </div>
        </div>

        <div class="stats-card" style="border-left: 4px solid #8b5cf6; background: #fff; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="stats-icon" style="background: #f5f3ff; color: #8b5cf6; padding: 10px; border-radius: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                </svg>
            </div>
            <div class="stats-info">
                <h3 class="stats-value" style="margin: 0;">{{ \App\Models\AnnouncementComment::whereIn('announcement_id', $myIds)->count() }}</h3>
                <p class="stats-label" style="margin: 0;">Comments Received</p>
            </div>
        </div>

    {{-- LOGIKA STUDENT --}}
    @elseif(auth()->user()->role === 'student')
        <div class="stats-card" style="border-left: 4px solid #06b6d4; background: #fff; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="stats-icon" style="background: #ecfeff; color: #06b6d4; padding: 10px; border-radius: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>
                </svg>
            </div>
            <div class="stats-info">
                <h3 class="stats-value" style="margin: 0;">{{ \App\Models\Announcement::count() }}</h3>
                <p class="stats-label" style="margin: 0;">Announcements Viewed</p>
            </div>
        </div>

        <div class="stats-card" style="border-left: 4px solid #ec4899; background: #fff; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="stats-icon" style="background: #fdf2f8; color: #ec4899; padding: 10px; border-radius: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </div>
            <div class="stats-info">
                <h3 class="stats-value" style="margin: 0;">{{ \App\Models\AnnouncementLike::where('user_id', auth()->id())->count() }}</h3>
                <p class="stats-label" style="margin: 0;">Likes Given</p>
            </div>
        </div>

        <div class="stats-card" style="border-left: 4px solid #8b5cf6; background: #fff; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <div class="stats-icon" style="background: #f5f3ff; color: #8b5cf6; padding: 10px; border-radius: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
            </div>
            <div class="stats-info">
                <h3 class="stats-value" style="margin: 0;">{{ \App\Models\AnnouncementComment::where('user_id', auth()->id())->count() }}</h3>
                <p class="stats-label" style="margin: 0;">Comments Posted</p>
            </div>
        </div>
    @endif
</div>

{{-- 3. RECENT ANNOUNCEMENTS --}}
<div class="card" style="border: 1px solid rgba(0,0,0,0.06); padding: 24px; border-radius: 16px; background: #fff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0; font-size: 18px; font-weight: 700; color: #111827;">Recent Feed</h2>
        <a href="{{ route('announcements.index') }}" style="font-size: 13px; color: #4f46e5; text-decoration: none; font-weight: 600;">View All Activity →</a>
    </div>
    
    @php
        $recent = \App\Models\Announcement::with('user')->latest()->take(5)->get();
    @endphp

    @if($recent->count() > 0)
        <div class="recent-list" style="display: flex; flex-direction: column; gap: 8px;">
            @foreach($recent as $announcement)
                <a href="{{ route('announcements.index') }}#announcement-{{ $announcement->id }}" 
                   style="display: flex; align-items: center; padding: 12px; border-radius: 12px; text-decoration: none; transition: all 0.2s; gap: 14px;"
                   onmouseover="this.style.background='#f8fafc'; this.style.transform='translateX(4px)'" 
                   onmouseout="this.style.background='transparent'; this.style.transform='translateX(0)'">
                    
                    <div style="background: #f1f5f9; padding: 10px; border-radius: 10px; color: #6366f1;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                    
                    <div style="flex: 1;">
                        <h4 style="margin: 0 0 2px; font-size: 14px; color: #1f2937; font-weight: 600;">{{ Str::limit($announcement->title, 50) }}</h4>
                        <p style="margin: 0; font-size: 12px; color: #9ca3af;">
                            By <span style="color: #6b7280; font-weight: 600;">{{ $announcement->user->name }}</span> • {{ $announcement->created_at->diffForHumans() }}
                        </p>
                    </div>

                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: #d1d5db;">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </a>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 30px 0;">
            <p style="color: #9ca3af; font-size: 14px;">No announcements to display.</p>
        </div>
    @endif
</div>

@endsection