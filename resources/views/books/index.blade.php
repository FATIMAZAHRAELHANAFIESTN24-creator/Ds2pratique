<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Catalog</title>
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
        .search-filter {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(56, 132, 255, 0.1);
            margin-bottom: 2rem;
        }
        .search-filter form {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 1rem;
            align-items: flex-end;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            font-weight: 600;
            color: #2064a6;
            margin-bottom: 0.5rem;
        }
        .form-group input,
        .form-group select {
            padding: 0.7rem;
            border: 1px solid #bdd4f6;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        .btn-search {
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-search:hover {
            background: linear-gradient(90deg, #4361ee, #4895ef);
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
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(56, 132, 255, 0.15);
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
        .book-availability {
            margin-top: 0.8rem;
            padding: 0.5rem;
            border-radius: 6px;
            text-align: center;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .available {
            background: #d1fae5;
            color: #065f46;
        }
        .unavailable {
            background: #fee2e2;
            color: #7f1d1d;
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
            transition: background 0.2s;
        }
        .book-link:hover {
            background: linear-gradient(90deg, #4361ee, #4895ef);
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }
        .pagination a, .pagination .page-item {
            padding: 0.6rem 1rem;
            border-radius: 6px;
            background: white;
            color: #4361ee;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(56, 132, 255, 0.1);
        }
        .pagination .active span {
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: white;
        }
        @media (max-width: 768px) {
            .search-filter form {
                grid-template-columns: 1fr;
            }
            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Library Catalog</h1>
        <div class="nav-links">
            <a href="{{ route('user.dashboard') }}">Dashboard</a>
            <a href="{{ route('user.favorites') }}"> Favorites</a>
            <a href="{{ route('user.requests') }}">My Requests</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
    </div>

    <div class="container">
        <div class="search-filter">
            <form action="{{ route('books.index') }}" method="GET">
                <div class="form-group">
                    <label for="search">Search Title or Author</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Search...">
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="available">Availability</label>
                    <select id="available" name="available">
                        <option value="">All Books</option>
                        <option value="1" {{ request('available') === '1' ? 'selected' : '' }}>Available Only</option>
                    </select>
                </div>
                <button type="submit" class="btn-search">Search</button>
            </form>
        </div>

        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 6px; margin-bottom: 2rem;">
                {{ session('success') }}
            </div>
        @endif

        @if($books->isEmpty())
            <div style="text-align: center; padding: 3rem; background: white; border-radius: 12px;">
                <p style="color: #999; font-size: 1.1rem;">No books found. Try adjusting your filters.</p>
            </div>
        @else
            <div class="books-grid">
                @foreach($books as $book)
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
                            <div class="book-availability {{ $book->available_copies > 0 ? 'available' : 'unavailable' }}">
                                {{ $book->available_copies > 0 ? 'Available' : 'Not Available' }}
                            </div>
                            <a href="{{ route('books.show', $book->id) }}" class="book-link">View Details</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination">
                {{ $books->links() }}
            </div>
        @endif
    </div>
</body>
</html>