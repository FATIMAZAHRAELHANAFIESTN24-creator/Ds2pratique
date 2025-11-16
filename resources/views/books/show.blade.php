<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title ?? 'Book' }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(110deg, #dbe8fd 0%, #ffffff 100%);
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: white;
            padding: 1rem 2rem;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .book-detail {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(56, 132, 255, 0.1);
            overflow: hidden;
        }
        .book-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
            padding: 2rem;
        }
        .book-cover {
            background: linear-gradient(135deg, #4895ef, #4361ee);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            font-weight: bold;
            min-height: 400px;
        }
        .book-info h1 {
            color: #2064a6;
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        .meta-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .meta-item {
            padding: 1rem;
            background: #f7fbff;
            border-radius: 8px;
        }
        .meta-label {
            color: #647799;
            font-size: 0.85rem;
            text-transform: uppercase;
            font-weight: 600;
        }
        .meta-value {
            color: #2064a6;
            font-size: 1.1rem;
            font-weight: 600;
            margin-top: 0.3rem;
        }
        .availability-badge {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }
        .available {
            background: #d1fae5;
            color: #065f46;
        }
        .unavailable {
            background: #fee2e2;
            color: #7f1d1d;
        }
        .description {
            color: #3d4e6b;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: white;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #4361ee, #4895ef);
        }
        .btn-secondary {
            background: #e0e7ff;
            color: #2064a6;
        }
        .btn-secondary:hover {
            background: #c7d2fe;
        }
        .btn-danger {
            background: #fee2e2;
            color: #7f1d1d;
        }
        .btn-danger:hover {
            background: #fca5a5;
        }
        .favorite-btn {
            background: none;
            border: 2px solid #4895ef;
            color: #4895ef;
            padding: 0.6rem 1.2rem;
        }
        .favorite-btn.favorited {
            background: #4895ef;
            color: white;
            border-color: #4895ef;
        }
        @media (max-width: 768px) {
            .book-content {
                grid-template-columns: 1fr;
            }
            .book-cover {
                min-height: 250px;
            }
            .meta-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="{{ route('books.index') }}">← Back to Catalog</a>
    </div>

    <div class="container">
        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 6px; margin-bottom: 2rem;">
                {{ session('success') }}
            </div>
        @endif

        <div class="book-detail">
            <div class="book-content">
                <div class="book-cover">
                    {{ strtoupper(substr($book->title, 0, 1)) }}
                </div>
                <div class="book-info">
                    <h1>{{ $book->title }}</h1>
                    <p style="color: #647799; font-size: 1.1rem; margin-bottom: 1.5rem;">by <strong>{{ $book->author ?? 'Unknown Author' }}</strong></p>

                    <div class="availability-badge {{ $book->available_copies > 0 ? 'available' : 'unavailable' }}">
                        @if($book->available_copies > 0)
                            ✓ Available ({{ $book->available_copies }} of {{ $book->total_copies }} copies)
                        @else
                            ✗ Not Available (On Reserve)
                        @endif
                    </div>

                    <div class="meta-info">
                        @if($book->category)
                            <div class="meta-item">
                                <div class="meta-label">Category</div>
                                <div class="meta-value">{{ $book->category }}</div>
                            </div>
                        @endif
                        @if($book->pages)
                            <div class="meta-item">
                                <div class="meta-label">Pages</div>
                                <div class="meta-value">{{ $book->pages }}</div>
                            </div>
                        @endif
                        @if($book->published_at)
                            <div class="meta-item">
                                <div class="meta-label">Published</div>
                                <div class="meta-value">{{ $book->published_at->format('Y') }}</div>
                            </div>
                        @endif
                        @if($book->location)
                            <div class="meta-item">
                                <div class="meta-label">Location</div>
                                <div class="meta-value">{{ $book->location }}</div>
                            </div>
                        @endif
                    </div>

                    @if($book->description)
                        <div class="description">
                            <strong style="color: #2064a6;">Summary</strong>
                            <p>{{ $book->description }}</p>
                        </div>
                    @endif

                    <div class="action-buttons">
                        @auth
                            @if(Auth::user()->role === 'user')
                                <form action="{{ route('books.request', $book->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        {{ $book->available_copies > 0 ? '📖 Borrow This Book' : '📋 Reserve This Book' }}
                                    </button>
                                </form>

                                <form action="{{ route('books.favorite', $book->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary favorite-btn {{ Auth::user()->favorites()->where('book_id', $book->id)->exists() ? 'favorited' : '' }}">
                                         {{ Auth::user()->favorites()->where('book_id', $book->id)->exists() ? 'Remove from' : 'Add to' }} Favorites
                                    </button>
                                </form>
                            @endif

                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-secondary"> Edit</a>
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this book?')" class="btn btn-danger"> Delete</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">Login to Borrow</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>