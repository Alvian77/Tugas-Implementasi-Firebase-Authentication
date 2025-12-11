<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Berita - Warta Ekonomi</title>
    <link rel="stylesheet" href="{{ asset('css/news.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
        overflow-x: hidden;
        width: 100vw;
        max-width: 100vw;
        }


        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #1a1d29;
            color: #fff;
            margin: 0;
            padding: 0;
            width: 100vw;
            max-width: 100vw;
        }

        .header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1100;
            background: #1a1d29;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #2a2d3a;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-name {
            font-size: 14px;
            color: #d0d0d0;
        }

        .logout-btn {
            background: transparent;
            border: 1px solid #2a2d3a;
            color: #f44336;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
        }

        .login-btn {
            background: #4caf50;
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
        }

        .discount-badge {
            background: linear-gradient(90deg, #e91e63, #ff9800);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        .header-title {
            font-size: 22px;
            font-weight: 600;
        }

        .search-icon {
            width: 24px;
            height: 24px;
            cursor: pointer;
        }

        .tabs {
            top: 60px;
            z-index: 2000;
            position: fixed;
            display: flex;
            background: #1a1d29;
            padding: 0 20px;
            overflow-x: auto;
            border-bottom: 1px solid #2a2d3a;
        }

        .tab {
            padding: 15px 20px;
            text-decoration: none;
            color: #8a8d9a;
            font-size: 16px;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }

        .tab.active {
            color: #fff;
            border-bottom-color: #fff;
            font-weight: 600;
        }

        .news-container {
            padding: 0;
            padding-top: 130px;
        }

        .news-item {
            background: #1a1d29;
            padding: 15px 20px;
            border-bottom: 1px solid #2a2d3a;
            display: flex;
            gap: 15px;
            text-decoration: none;
            color: inherit;
            transition: background 0.2s;
        }

        .news-item:hover {
            background: #22253a;
        }

        .news-item:active {
            background: #2a2d3a;
        }

        .news-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .news-content {
            flex: 1;
        }

        .news-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .news-source {
            color: #8a8d9a;
            font-size: 13px;
        }

        .news-time {
            color: #8a8d9a;
            font-size: 13px;
        }

        .ticker-badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .ticker-positive {
            background: rgba(76, 175, 80, 0.2);
            color: #4caf50;
        }

        .ticker-negative {
            background: rgba(244, 67, 54, 0.2);
            color: #f44336;
        }

        .news-title {
            font-size: 16px;
            line-height: 1.4;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .btn {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        /* .btn-buy {
            background: #4caf50;
            color: white;
        }

        .btn-sell {
            background: #f44336;
            color: white;
        } */

        .btn:active {
            transform: scale(0.98);
        }

        .bottom-nav {
            position: fixed;
            bottom: 0px;
            left: 0;
            right: 0;
            background: #1a1d29;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            border-top: 1px solid #2a2d3a;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #8a8d9a;
            font-size: 12px;
            text-decoration: none;
            gap: 5px;
        }

        .nav-item.active {
            color: #fff;
        }

        .nav-icon {
            width: 24px;
            height: 24px;
        }

        .time-ago {
            color: #8a8d9a;
            font-size: 12px;
        }

        .search-btn{
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0;
        }

        .search-icon {
            vertical-align: middle;
            color: #fff;
        }

        .search-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.7);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-overlay.active .search-bar {
            width: 90%;
        }

    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <div class="discount-badge">Hemat 60%</div>
            <div class="header-title">Berita</div>
            <button class="search-btn" aria-label="Cari">
                <svg class="search-icon" width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8" stroke-width="2"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"></line>
                </svg>
            </button>
        </div>

        <div id="searchOverlay" class="search-overlay" style="display:none;">
            <div class="search-box">
                <button id="closeSearch" class="close-btn" aria-label="Tutup">&times;</button>
                <input type="text" class="search-input" placeholder="Cari berita...">
                <button class="search-submit">Cari</button>
            </div>
        </div>

        <div class="user-menu">
            @auth
                <span class="user-name">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="login-btn">Login</a>
            @endauth
        </div>
    </div>

    <div class="tabs">
        <a href="/?category=sorotan" class="tab {{ $category === 'sorotan' ? 'active' : '' }}">Sorotan</a>
        <a href="/?category=breaking" class="tab {{ $category === 'breaking' ? 'active' : '' }}">Breaking 🔥</a>
        <a href="/?category=terpopuler" class="tab {{ $category === 'terpopuler' ? 'active' : '' }}">Terpopuler</a>
        <a href="/?category=mata-uang" class="tab {{ $category === 'mata-uang' ? 'active' : '' }}">Mata Uang</a>
    </div>

    <div class="news-container">
        @forelse($news as $item)
        <a href="{{ route('news.show', $item) }}" class="news-item">
            <img src="{{ $item->image }}" alt="{{ $item->title }}" class="news-image">
            <div class="news-content">
                <div class="news-meta">
                    <span class="news-source">{{ $item->source }}</span>
                    <span class="news-time">{{ $item->published_at->diffForHumans() }}</span>
                </div>
                
                @if($item->ticker)
                <div class="news-meta">
                    <span class="ticker-badge {{ strpos($item->ticker_change, '+') === 0 ? 'ticker-positive' : 'ticker-negative' }}">
                        {{ $item->ticker }} {{ $item->ticker_change }}
                    </span>
                </div>
                @endif
                
                <h3 class="news-title">{{ $item->title }}</h3>
            </div>
        </a>
        @empty
        <div style="padding: 40px 20px; text-align: center; color: #8a8d9a;">
            Belum ada berita tersedia
        </div>
        @endforelse
    </div>

    <div class="bottom-nav">
        <a href="#" class="nav-item">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
            </svg>
            <span>Pasar</span>
        </a>
        <a href="#" class="nav-item active">
            <svg class="nav-icon" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"></path>
            </svg>
            <span>Berita</span>
        </a>
        <a href="#" class="nav-item">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>Ide</span>
        </a>
        <a href="#" class="nav-item">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
            </svg>
            <span>Watchlist</span>
        </a>
        <a href="#" class="nav-item">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <span>Lainnya</span>
        </a>
    </div>
</body>
</html>