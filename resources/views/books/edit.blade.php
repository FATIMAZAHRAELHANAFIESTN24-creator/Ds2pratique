<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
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
            max-width: 600px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .form-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(56, 132, 255, 0.1);
        }
        h1 {
            color: #2064a6;
            margin-bottom: 2rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            color: #2064a6;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #bdd4f6;
            border-radius: 6px;
            font-size: 0.95rem;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #4895ef;
            background: #f7fbff;
            outline: none;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        .error-messages {
            background: #fee2e2;
            color: #7f1d1d;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 2rem;
        }
        .error-messages ul {
            list-style: none;
        }
        .error-messages li {
            margin: 0.5rem 0;
        }
        .btn-submit {
            width: 100%;
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: white;
            border: none;
            padding: 0.8rem;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.2s;
        }
        .btn-submit:hover {
            background: linear-gradient(90deg, #4361ee, #4895ef);
        }
        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="{{ route('books.show', $book->id) }}">← Back to Book</a>
    </div>

    <div class="container">
        <div class="form-card">
            <h1>📝 Edit Book</h1>

            @if($errors->any())
                <div class="error-messages">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('books.update', $book->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required>
                </div>

                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}">
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" value="{{ old('category', $book->category) }}">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="pages">Number of Pages</label>
                        <input type="number" id="pages" name="pages" value="{{ old('pages', $book->pages) }}" min="1">
                    </div>
                    <div class="form-group">
                        <label for="published_at">Published Year</label>
                        <input type="date" id="published_at" name="published_at" value="{{ old('published_at', $book->published_at ? $book->published_at->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="total_copies">Total Copies</label>
                        <input type="number" id="total_copies" name="total_copies" value="{{ old('total_copies', $book->total_copies) }}" min="1">
                    </div>
                    <div class="form-group">
                        <label for="available_copies">Available Copies</label>
                        <input type="number" id="available_copies" name="available_copies" value="{{ old('available_copies', $book->available_copies) }}" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label for="location">Location in Library</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $book->location) }}">
                </div>

                <div class="form-group">
                    <label for="cover_image">Cover Image URL</label>
                    <input type="text" id="cover_image" name="cover_image" value="{{ old('cover_image', $book->cover_image) }}">
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $book->description) }}</textarea>
                </div>

                <button type="submit" class="btn-submit">✅ Update Book</button>
            </form>
        </div>
    </div>
</body>
</html>