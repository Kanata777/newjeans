@extends('layouts.app')

@section('title', 'Songs')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,600;0,700;1,300;1,600&family=Syne:wght@400;500;700;800&display=swap');

    :root {
        --gold: #FFD700;
        --gold-dim: rgba(255, 215, 0, 0.15);
        --gold-border: rgba(255, 215, 0, 0.2);
        --surface: #0e0e0e;
        --surface-2: #151515;
        --surface-3: #1a1a1a;
        --text: #f0ede8;
        --text-muted: #5a5652;
        --text-sub: #8a857e;
    }

    .songs-root {
        font-family: 'Syne', sans-serif;
        background: var(--surface);
        min-height: 100vh;
        color: var(--text);
    }

    /* ── Page Header ── */
    .page-header {
        position: relative;
        padding: 56px 0 48px;
        overflow: hidden;
    }

    .page-header::before {
        content: 'SONGS';
        position: absolute;
        top: 10px;
        left: -6px;
        font-family: 'Cormorant Garamond', serif;
        font-size: 11rem;
        font-weight: 700;
        color: rgba(255, 215, 0, 0.03);
        letter-spacing: -0.04em;
        pointer-events: none;
        white-space: nowrap;
        line-height: 1;
        user-select: none;
    }

    .header-eyebrow {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .header-eyebrow span {
        font-size: 0.65rem;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--gold);
        font-weight: 700;
    }

    .eyebrow-line {
        height: 1px;
        width: 40px;
        background: var(--gold);
        opacity: 0.5;
    }

    .page-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 4.5rem;
        font-weight: 600;
        color: var(--text);
        line-height: 0.9;
        letter-spacing: -0.02em;
        margin: 0;
    }

    .page-title em {
        font-style: italic;
        color: var(--gold);
    }

    .header-count {
        font-family: 'Syne', sans-serif;
        font-size: 0.78rem;
        color: var(--text-muted);
        margin-top: 14px;
        letter-spacing: 0.08em;
    }

    /* ── Song Grid ── */
    .songs-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 2px;
    }

    /* ── Song Card ── */
    .song-card {
        display: block;
        text-decoration: none;
        position: relative;
        background: var(--surface-2);
        overflow: hidden;
        group: true;
    }

    .song-card::after {
        content: '';
        position: absolute;
        inset: 0;
        border: 1px solid transparent;
        pointer-events: none;
        transition: border-color 0.3s ease;
        z-index: 5;
    }

    .song-card:hover::after {
        border-color: var(--gold);
    }

    /* Cover */
    .cover-wrap {
        position: relative;
        aspect-ratio: 1 / 1;
        overflow: hidden;
    }

    .cover-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94), filter 0.4s ease;
        filter: brightness(0.92) saturate(0.8);
    }

    .song-card:hover .cover-img {
        transform: scale(1.07);
        filter: brightness(1) saturate(1);
    }

    .cover-placeholder {
        width: 100%;
        height: 100%;
        background: var(--surface-3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
    }

    /* Track number badge */
    .track-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        font-family: 'Cormorant Garamond', serif;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.1em;
        color: var(--gold);
        background: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(8px);
        border: 1px solid var(--gold-border);
        padding: 3px 9px;
        z-index: 3;
    }

    /* Hover overlay */
    .cover-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.1) 50%, transparent 100%);
        opacity: 0;
        transition: opacity 0.35s ease;
        z-index: 2;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: 20px;
    }

    .song-card:hover .cover-overlay {
        opacity: 1;
    }

    .play-hint {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--gold);
        font-size: 0.7rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        font-weight: 700;
    }

    .play-circle {
        width: 30px;
        height: 30px;
        border: 1.5px solid var(--gold);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .play-circle svg {
        width: 10px;
        height: 10px;
    }

    /* Card body */
    .card-body {
        padding: 16px 18px 18px;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    .song-title {
        font-family: 'Syne', sans-serif;
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 5px;
        transition: color 0.2s;
    }

    .song-card:hover .song-title {
        color: var(--gold);
    }

    .album-name {
        font-family: 'Cormorant Garamond', serif;
        font-size: 0.82rem;
        font-style: italic;
        color: var(--gold);
        opacity: 0.75;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 10px;
    }

    .card-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        padding-top: 10px;
    }

    .meta-track {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: var(--text-muted);
        font-weight: 700;
    }

    .meta-duration {
        font-family: 'Cormorant Garamond', serif;
        font-size: 0.88rem;
        color: var(--text-sub);
        font-weight: 600;
        letter-spacing: 0.05em;
    }

    /* ── Stagger animation ── */
    .song-card {
        opacity: 0;
        transform: translateY(16px);
        animation: fadeUp 0.45s ease forwards;
    }

    @keyframes fadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ── Empty State ── */
    .empty-state {
        grid-column: 1 / -1;
        padding: 80px 24px;
        text-align: center;
    }

    .empty-icon {
        font-size: 3.5rem;
        opacity: 0.15;
        margin-bottom: 16px;
    }

    .empty-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.8rem;
        color: var(--text-muted);
        font-style: italic;
    }

    /* ── Pagination ── */
    .pagination-wrap {
        margin-top: 48px;
        display: flex;
        justify-content: center;
        padding-bottom: 40px;
    }

    .pagination-wrap nav {
        width: 100%;
    }

    /* Style Laravel pagination */
    .pagination-wrap .pagination {
        display: flex;
        justify-content: center;
        gap: 4px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .pagination-wrap .page-item .page-link,
    .pagination-wrap span[aria-current] span,
    .pagination-wrap a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        font-family: 'Syne', sans-serif;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        color: var(--text-sub);
        background: var(--surface-2);
        border: 1px solid rgba(255, 255, 255, 0.07);
        text-decoration: none;
        transition: all 0.2s;
    }

    .pagination-wrap a:hover {
        color: var(--gold);
        border-color: var(--gold-border);
        background: var(--gold-dim);
    }

    .pagination-wrap [aria-current] span {
        color: #000;
        background: var(--gold);
        border-color: var(--gold);
    }

    /* Separator line */
    .sep {
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.2), transparent);
        margin-bottom: 32px;
    }
</style>

<div class="songs-root">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-eyebrow">
            <div class="eyebrow-line"></div>
            <span>Katalog Musik</span>
            <div class="eyebrow-line"></div>
        </div>
        <h1 class="page-title">All <em>Songs</em></h1>
        <p class="header-count">{{ $songs->total() ?? $songs->count() }} lagu tersedia</p>
    </div>

    <div class="sep"></div>

    <!-- Grid -->
    <div class="songs-grid">
        @forelse($songs as $i => $item)
        <a href="/songs/{{ $item->id }}" class="song-card" style="animation-delay: {{ ($i % 8) * 55 }}ms">

            <!-- Cover -->
            <div class="cover-wrap">
                @if($item->cover)
                <img src="{{ asset('storage/'.$item->cover) }}" class="cover-img" alt="{{ $item->title }}">
                @else
                <div class="cover-placeholder">🎵</div>
                @endif

                @if($item->track_number)
                <div class="track-badge">Track {{ $item->track_number }}</div>
                @endif

                <div class="cover-overlay">
                    <div class="play-hint">
                        <div class="play-circle">
                            <svg viewBox="0 0 10 10" fill="currentColor">
                                <path d="M3 2l5 3-5 3z" />
                            </svg>
                        </div>
                        Detail
                    </div>
                </div>
            </div>

            <!-- Body -->
            <div class="card-body">
                <div class="song-title">{{ $item->title }}</div>
                <div class="album-name">{{ $item->album->title ?? '— Single —' }}</div>
                <div class="card-meta">
                    <span class="meta-track">
                        @if($item->track_number)
                        #{{ $item->track_number }}
                        @else
                        —
                        @endif
                    </span>
                    <span class="meta-duration">{{ $item->duration ?? '—' }}</span>
                </div>
            </div>

        </a>
        @empty
        <div class="empty-state">
            <div class="empty-icon">🎵</div>
            <p class="empty-title">Belum ada lagu tersedia</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="pagination-wrap">
        {{ $songs->links() }}
    </div>
</div>

@endsection