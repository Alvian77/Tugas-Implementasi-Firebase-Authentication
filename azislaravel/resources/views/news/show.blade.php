<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }} - Portal Berita</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #1a1d29;
            color: #fff;
            padding-bottom: 80px;
        }

        .header {
            background: #1a1d29;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid #2a2d3a;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .back-button {
            width: 24px;
            height: 24px;
            cursor: pointer;
            color: #fff;
        }

        .header-title {
            font-size: 18px;
            font-weight: 600;
            flex: 1;
        }

        .article-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .article-content {
            padding: 20px;
        }

        .article-meta {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #2a2d3a;
        }

        .article-source {
            color: #8a8d9a;
            font-size: 14px;
        }

        .article-time {
            color: #8a8d9a;
            font-size: 14px;
        }

        .ticker-badge {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            margin-left: auto;
        }

        .ticker-positive {
            background: rgba(76, 175, 80, 0.2);
            color: #4caf50;
        }

        .ticker-negative {
            background: rgba(244, 67, 54, 0.2);
            color: #f44336;
        }

        .article-title {
            font-size: 24px;
            line-height: 1.4;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .article-body {
            font-size: 16px;
            line-height: 1.8;
            color: #d0d0d0;
        }

        .article-body p {
            margin-bottom: 15px;
        }

        .action-buttons {
            position: fixed;
            bottom: 20px;
            left: 20px;
            right: 20px;
            display: flex;
            gap: 15px;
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

        .btn:active {
            transform: scale(0.98);
        }

        .related-section {
            padding: 20px;
            background: #141620;
            margin-top: 30px;
        }

        .related-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
        }

    </style>
</head>
<body>
    <div class="header">
        <a href="/" style="display: flex; align-items: center;">
            <svg class="back-button" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div class="header-title">Detail Berita</div>
    </div>

    <img src="{{ $news->image }}" alt="{{ $news->title }}" class="article-image">

    <div class="article-content">
        <div class="article-meta">
            <span class="article-source">{{ $news->source }}</span>
            <span class="article-time">{{ $news->published_at->diffForHumans() }}</span>
            
            @if($news->ticker)
            <span class="ticker-badge {{ strpos($news->ticker_change, '+') === 0 ? 'ticker-positive' : 'ticker-negative' }}">
                {{ $news->ticker }} {{ $news->ticker_change }}
            </span>
            @endif
        </div>

        <h1 class="article-title">{{ $news->title }}</h1>

        <div class="article-body">
            <p>{{ $news->content }}</p>
            
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>

            <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>
        </div>
    </div>

    <div class="related-section">
        <h2 class="related-title">Komentar ({{ $news->comments->count() }})</h2>
        
        @auth
        <form method="POST" action="{{ route('comments.store', $news) }}" style="margin-bottom: 20px;">
            @csrf
            <textarea name="content" rows="3" placeholder="Tulis komentar Anda..." style="width: 100%; padding: 12px; background: #22253a; border: 1px solid #2a2d3a; border-radius: 8px; color: #fff; font-size: 14px; resize: vertical;" required></textarea>
            @error('content')
                <div style="color: #f44336; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
            @enderror
            <button type="submit" style="margin-top: 10px; padding: 10px 20px; background: #4caf50; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 600;">Kirim Komentar</button>
        </form>
        @else
        <div style="background: #22253a; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
            <p style="color: #8a8d9a; font-size: 14px; margin-bottom: 10px;">Silakan login untuk berkomentar</p>
            <a href="{{ route('login') }}" style="display: inline-block; padding: 10px 20px; background: #4caf50; color: white; text-decoration: none; border-radius: 6px; font-size: 14px; font-weight: 600;">Login</a>
        </div>
        @endauth

        <div class="comments-list">
            @forelse($news->comments as $comment)
            <div style="background: #22253a; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 10px;">
                    <div>
                        <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px;">{{ $comment->user->name }}</div>
                        <div style="color: #8a8d9a; font-size: 12px;">{{ $comment->created_at->diffForHumans() }}</div>
                    </div>
                    @auth
                        @if($comment->user_id === auth()->id())
                        <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: transparent; border: none; color: #f44336; cursor: pointer; font-size: 12px; padding: 5px;">Hapus</button>
                        </form>
                        @endif
                    @endauth
                </div>
                <p style="color: #d0d0d0; font-size: 14px; line-height: 1.5;">{{ $comment->content }}</p>
            </div>
            @empty
            <p style="color: #8a8d9a; font-size: 14px; text-align: center; padding: 20px;">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
            @endforelse
        </div>
    </div>
</body>
</html>
