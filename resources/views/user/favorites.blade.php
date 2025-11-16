<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favorites</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 {
            font-size: 1.5rem;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        h2 {
            color: #2064a6;
            margin-bottom: 2rem;
            font-size: 1.8rem;
        }
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .book-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(56, 132, 255, 0.1);
            overflow: hidden;
            transition: transform 0.2s;
        }
        .book-card:hover {
            transform: translateY(-4px);
        }
        .book-cover {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #4895ef, #4361ee);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            font-weight: bold;
        }
        .book-info {
            padding: 1.2rem;
        }
        .book-info h3 {
            color: #2064a6;
            font-size: 1rem;
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .book-info p {
            color: #647799;
            font-size: 0.85rem;
            margin: 0.3rem 0;
        }
        .book-link {
            display: inline-block;
            width: 100%;
            margin-top: 1rem;
            padding: 0.6rem;
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 12px;
        }
        .empty-state p {
            color: #999;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }
        .empty-state a {
            color: #4361ee;
            text-decoration: none;
            font-weight: 600;
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }
        .pagination a {
            padding: 0.6rem 1rem;
            background: white;
            color: #4361ee;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>❤️ My Favorites</h1>
        <div class="nav-links">
            <a href="{{ route('books.index') }}">Catalog</a>
            <a href="{{ route('user.dashboard') }}">Dashboard</a>
            <a href="{{ route('user.requests') }}">My Requests</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
    </div>

    <div class="container">
        @if($favorites->isEmpty())
            <div class="empty-state">
                <p>You haven't added any favorite books yet.</p>
                <a href="{{ route('books.index') }}">Browse the catalog →</a>
            </div>
        @else
            <div class="books-grid">
                @foreach($favorites as $book)
                    <div class="book-card">
                        <div class="book-cover">
                            {{ strtoupper(substr($book->title, 0, 1)) }}
                        </div>
                        <div class="book-info">
                            <h3>{{ $book->title }}</h3>
                            <p><strong>{{ $book->author ?? 'Unknown Author' }}</strong></p>
                            @if($book->category)
                                <p style="color: #4895ef;">{{ $book->category }}</p>
                            @endif
                            <a href="{{ route('books.show', $book->id) }}" class="book-link">View Details</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination">
                {{ $favorites->links() }}
            </div>
        @endif
    </div>
</body>
</html>
