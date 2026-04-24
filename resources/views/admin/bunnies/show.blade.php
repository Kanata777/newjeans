@extends('layouts.admin')

@section('title', $bunny->name)

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap');

    .profile-root {
        font-family: 'DM Sans', sans-serif;
        min-height: 100vh;
        background: #0a0a0a;
        padding: 0 0 3rem 0;
    }

    /* ── Hero Banner ── */
    .profile-hero {
        position: relative;
        height: 220px;
        background: linear-gradient(135deg, #1a1a1a 0%, #0f0f0f 50%, #1c1400 100%);
        overflow: hidden;
        margin-bottom: 0;
    }

    .profile-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 80% at 20% 50%, rgba(255, 215, 0, 0.12) 0%, transparent 70%),
            radial-gradient(ellipse 40% 60% at 80% 30%, rgba(255, 180, 0, 0.07) 0%, transparent 60%);
    }

    .profile-hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 80px;
        background: linear-gradient(to top, #0a0a0a, transparent);
    }

    .hero-grid-lines {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 215, 0, 0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 215, 0, 0.04) 1px, transparent 1px);
        background-size: 48px 48px;
    }

    /* ── Back Button ── */
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.82rem;
        font-weight: 500;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        text-decoration: none;
        padding: 8px 14px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.04);
        backdrop-filter: blur(8px);
        transition: all 0.2s ease;
        position: relative;
        z-index: 10;
    }

    .back-btn:hover {
        color: #FFD700;
        border-color: rgba(255, 215, 0, 0.35);
        background: rgba(255, 215, 0, 0.07);
        transform: translateX(-2px);
    }

    .back-btn svg {
        width: 14px;
        height: 14px;
        transition: transform 0.2s;
    }

    .back-btn:hover svg {
        transform: translateX(-2px);
    }

    /* ── Avatar Card ── */
    .avatar-wrap {
        position: relative;
        width: fit-content;
        margin: 0 auto;
    }

    .avatar-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #FFD700;
        box-shadow: 0 0 0 6px rgba(255, 215, 0, 0.1), 0 20px 50px rgba(0, 0, 0, 0.6);
        display: block;
    }

    .avatar-glow {
        position: absolute;
        inset: -6px;
        border-radius: 50%;
        background: conic-gradient(from 0deg, #FFD700, #FFA500, #FFD700);
        z-index: -1;
        animation: spin 6s linear infinite;
        opacity: 0.35;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* ── Info Card ── */
    .card {
        background: #111111;
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 16px;
        overflow: hidden;
        transition: border-color 0.2s;
    }

    .card:hover {
        border-color: rgba(255, 215, 0, 0.18);
    }

    .card-header {
        padding: 18px 24px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(255, 255, 255, 0.02);
    }

    .card-header h2 {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.95rem;
        font-weight: 600;
        color: #fff;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .badge {
        background: #FFD700;
        color: #000;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 2px 10px;
        border-radius: 99px;
    }

    /* ── Stats ── */
    .stat-box {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 12px;
        padding: 14px 8px;
        text-align: center;
        transition: all 0.2s;
    }

    .stat-box:hover {
        border-color: rgba(255, 215, 0, 0.3);
        background: rgba(255, 215, 0, 0.05);
        transform: translateY(-2px);
    }

    .stat-num {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 900;
        color: #FFD700;
        line-height: 1;
        display: block;
    }

    .stat-label {
        font-size: 0.65rem;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 500;
        margin-top: 4px;
        display: block;
    }

    /* ── You badge ── */
    .you-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 3px 12px;
        border-radius: 99px;
        letter-spacing: 0.03em;
        box-shadow: 0 2px 12px rgba(34, 197, 94, 0.3);
    }

    /* ── Edit Button ── */
    .edit-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 11px 0;
        background: linear-gradient(135deg, #FFD700, #FFA500);
        color: #000;
        font-weight: 700;
        font-size: 0.85rem;
        border-radius: 10px;
        text-decoration: none;
        letter-spacing: 0.02em;
        transition: all 0.2s;
        box-shadow: 0 4px 20px rgba(255, 215, 0, 0.25);
    }

    .edit-btn:hover {
        background: linear-gradient(135deg, #ffe033, #FFB800);
        transform: translateY(-1px);
        box-shadow: 0 8px 28px rgba(255, 215, 0, 0.35);
    }

    /* ── Favorite Row ── */
    .fav-row {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 22px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        transition: background 0.15s;
    }

    .fav-row:last-child {
        border-bottom: none;
    }

    .fav-row:hover {
        background: rgba(255, 215, 0, 0.04);
    }

    .fav-thumb {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 8px;
        flex-shrink: 0;
    }

    .fav-thumb-round {
        border-radius: 50%;
        border: 2px solid rgba(255, 215, 0, 0.4);
    }

    .fav-placeholder {
        width: 44px;
        height: 44px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .fav-placeholder.round {
        border-radius: 50%;
    }

    .fav-title {
        color: #fff;
        font-weight: 600;
        font-size: 0.88rem;
        text-decoration: none;
        transition: color 0.15s;
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 260px;
    }

    .fav-title:hover {
        color: #FFD700;
    }

    .fav-sub {
        color: #555;
        font-size: 0.75rem;
        margin-top: 2px;
    }

    .fav-meta {
        color: #444;
        font-size: 0.75rem;
        margin-left: auto;
        white-space: nowrap;
    }

    .empty-state {
        padding: 40px 24px;
        text-align: center;
    }

    .empty-icon {
        font-size: 2rem;
        opacity: 0.3;
        margin-bottom: 10px;
    }

    .empty-text {
        color: #444;
        font-size: 0.83rem;
    }

    /* ── Name ── */
    .bunny-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.75rem;
        font-weight: 900;
        color: #fff;
        margin: 0 0 4px;
        letter-spacing: -0.02em;
    }

    .bunny-bio {
        color: #666;
        font-size: 0.83rem;
        font-style: italic;
        line-height: 1.5;
        margin-top: 6px;
    }

    /* ── Divider line ── */
    .gold-line {
        width: 40px;
        height: 2px;
        background: linear-gradient(90deg, #FFD700, transparent);
        border-radius: 2px;
        margin: 10px auto;
    }

    /* ── Section label for left column top ── */
    .section-eyebrow {
        font-size: 0.62rem;
        text-transform: uppercase;
        letter-spacing: 0.14em;
        color: #FFD700;
        font-weight: 700;
        margin-bottom: 3px;
    }
</style>

<div class="profile-root">

    <!-- Hero Banner -->
    <div class="profile-hero">
        <div class="hero-grid-lines"></div>
        <!-- Back button inside hero -->
        <div style="position:absolute; top:20px; left:24px; z-index:20;">
            <a href="javascript:history.back()" class="back-btn">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 12L6 8l4-4" />
                </svg>
                Kembali
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div style="max-width: 1100px; margin: -60px auto 0; padding: 0 24px; position: relative; z-index: 5;">
        <div style="display: grid; grid-template-columns: 280px 1fr; gap: 24px; align-items: start;">

            <!-- ── LEFT COLUMN ── -->
            <div style="display: flex; flex-direction: column; gap: 16px;">

                <!-- Profile Card -->
                <div class="card" style="padding: 28px 20px; text-align: center;">
                    <p class="section-eyebrow">Profil Bunny</p>

                    <div class="avatar-wrap" style="margin: 12px auto 16px;">
                        <div class="avatar-glow"></div>
                        <img src="{{ $bunny->avatar ? asset('storage/'.$bunny->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($bunny->name).'&background=FFD700&color=000&size=128' }}"
                            class="avatar-img">
                    </div>

                    <h2 class="bunny-name">{{ $bunny->name }}</h2>

                    @if($bunny->id === auth()->id())
                    <div style="margin: 6px 0;">
                        <span class="you-badge">✦ That's you!</span>
                    </div>
                    @endif

                    <div class="gold-line"></div>

                    @if($bunny->bio)
                    <p class="bunny-bio">"{{ $bunny->bio }}"</p>
                    @else
                    <p class="bunny-bio" style="color:#333;">No bio yet.</p>
                    @endif
                </div>

                <!-- Stats Card -->
                <div class="card" style="padding: 20px;">
                    <p style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.1em; color:#555; font-weight:600; margin-bottom:14px;">Statistik Favorit</p>
                    <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                        <div class="stat-box">
                            <span class="stat-num">{{ $favoriteSongs->count() }}</span>
                            <span class="stat-label">Songs</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-num">{{ $favoriteAlbums->count() }}</span>
                            <span class="stat-label">Albums</span>
                        </div>
                        <div class="stat-box">
                            <span class="stat-num">{{ $favoriteMembers->count() }}</span>
                            <span class="stat-label">Members</span>
                        </div>
                    </div>
                </div>

                <!-- Edit Button (own profile) -->
                @if($bunny->id === auth()->id())
                <a href="/profile" class="edit-btn">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                    </svg>
                    Edit My Profile
                </a>
                @endif

            </div>

            <!-- ── RIGHT COLUMN ── -->
            <div style="display: flex; flex-direction: column; gap: 18px; padding-top: 70px;">

                <!-- Favorite Songs -->
                <div class="card">
                    <div class="card-header">
                        <h2>
                            <span style="font-size:1rem;">🎵</span>
                            Favorite Songs
                        </h2>
                        <span class="badge">{{ $favoriteSongs->count() }}</span>
                    </div>
                    @forelse($favoriteSongs as $fav)
                    <div class="fav-row">
                        @if($fav->favoriteable && $fav->favoriteable->cover)
                        <img src="{{ asset('storage/'.$fav->favoriteable->cover) }}" class="fav-thumb">
                        @else
                        <div class="fav-placeholder">🎵</div>
                        @endif
                        <div style="flex:1; min-width:0;">
                            <a href="/songs/{{ $fav->favoriteable_id }}" class="fav-title">
                                {{ $fav->favoriteable->title ?? '-' }}
                            </a>
                            <p class="fav-sub">{{ $fav->favoriteable->album->title ?? '-' }}</p>
                        </div>
                        <span class="fav-meta">{{ $fav->favoriteable->duration ?? '' }}</span>
                    </div>
                    @empty
                    <div class="empty-state">
                        <div class="empty-icon">🎵</div>
                        <p class="empty-text">Belum ada lagu favorit</p>
                    </div>
                    @endforelse
                </div>

                <!-- Favorite Albums -->
                <div class="card">
                    <div class="card-header">
                        <h2>
                            <span style="font-size:1rem;">💿</span>
                            Favorite Albums
                        </h2>
                        <span class="badge">{{ $favoriteAlbums->count() }}</span>
                    </div>
                    @forelse($favoriteAlbums as $fav)
                    <div class="fav-row">
                        @if($fav->favoriteable && $fav->favoriteable->cover)
                        <img src="{{ asset('storage/'.$fav->favoriteable->cover) }}" class="fav-thumb">
                        @else
                        <div class="fav-placeholder">💿</div>
                        @endif
                        <div style="flex:1; min-width:0;">
                            <a href="/albums/{{ $fav->favoriteable_id }}" class="fav-title">
                                {{ $fav->favoriteable->title ?? '-' }}
                            </a>
                            <p class="fav-sub">{{ $fav->favoriteable->release_date ?? '-' }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <div class="empty-icon">💿</div>
                        <p class="empty-text">Belum ada album favorit</p>
                    </div>
                    @endforelse
                </div>

                <!-- Favorite Members -->
                <div class="card">
                    <div class="card-header">
                        <h2>
                            <span style="font-size:1rem;">🐰</span>
                            Favorite Members
                        </h2>
                        <span class="badge">{{ $favoriteMembers->count() }}</span>
                    </div>
                    @forelse($favoriteMembers as $fav)
                    <div class="fav-row">
                        @if($fav->favoriteable && $fav->favoriteable->photo)
                        <img src="{{ asset('storage/'.$fav->favoriteable->photo) }}" class="fav-thumb fav-thumb-round">
                        @else
                        <div class="fav-placeholder round">🐰</div>
                        @endif
                        <div style="flex:1; min-width:0;">
                            <a href="/members/{{ $fav->favoriteable_id }}" class="fav-title">
                                {{ $fav->favoriteable->stage_name ?? '-' }}
                            </a>
                            <p class="fav-sub">{{ $fav->favoriteable->position ?? '-' }}</p>
                        </div>
                        <span class="fav-meta">{{ $fav->favoriteable->nationality ?? '' }}</span>
                    </div>
                    @empty
                    <div class="empty-state">
                        <div class="empty-icon">🐰</div>
                        <p class="empty-text">Belum ada member favorit</p>
                    </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</div>

@endsection