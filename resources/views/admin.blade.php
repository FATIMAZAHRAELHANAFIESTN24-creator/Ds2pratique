<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Library</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(110deg, #e6ecfa 0%, #ffffff 100%);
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
            font-weight: 700;
        }
        .navbar .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid white;
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }
        .navbar .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        h2 {
            color: #2064a6;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(56, 132, 255, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(56, 132, 255, 0.15);
        }
        .card h3 {
            color: #2064a6;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }
        .card .stat {
            font-size: 2rem;
            font-weight: 700;
            color: #4361ee;
        }
        .card p {
            color: #647799;
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }
        .admin-section, .books-section {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(56, 132, 255, 0.1);
            margin-bottom: 2rem;
        }
        .admin-section h3, .books-section h3 {
            color: #2064a6;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        .btn, .add-book-btn {
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn:hover, .add-book-btn:hover {
            background: linear-gradient(90deg, #4361ee, #4895ef);
        }
        .users-table, .books-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        .users-table thead, .books-table thead {
            background: #f7fbff;
            border-bottom: 2px solid #bdd4f6;
        }
        .users-table th, .books-table th {
            padding: 0.8rem;
            text-align: left;
            color: #2064a6;
            font-weight: 600;
        }
        .users-table td, .books-table td {
            padding: 0.8rem;
            border-bottom: 1px solid #e0e7ff;
            color: #3d4e6b;
        }
        .role-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .role-admin {
            background: #fef3c7;
            color: #b45309;
        }
        .role-user {
            background: #dbeafe;
            color: #0369a1;
        }
        .category-badge {
            display: inline-block;
            padding: 0.25rem 0.7rem;
            border-radius: 12px;
            font-size: 0.86rem;
            font-weight: 500;
            background: #f0f8ea;
            color: #217a36;
        }
        @media (max-width: 700px) {
            .navbar {
                padding: 1rem 0.6rem;
            }
            .container {
                padding: 0 0.3rem;
            }
            .admin-section, .books-section {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Library Admin Dashboard</h1>
        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
    @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="container">
        <h2>Welcome, Admin!</h2>
        <div class="dashboard-grid">
            <div class="card">
                <h3>Total Users</h3>
                <div class="stat">{{ \App\Models\User::count() }}</div>
                <p>Registered members</p>
            </div>
            <div class="card">
                <h3>Total Admins</h3>
                <div class="stat">{{ \App\Models\User::where('role', 'admin')->count() }}</div>
                <p>Admin accounts</p>
            </div>
            <div class="card">
                <h3>Regular Users</h3>
                <div class="stat">{{ \App\Models\User::where('role', 'user')->count() }}</div>
                <p>Standard members</p>
            </div>
            <div class="card">
                <h3>Total Books</h3>
                <div class="stat">{{ \App\Models\Book::count() }}</div>
                <p>Books in library</p>
            </div>
        </div>

        <div class="admin-section">
            <h3>All Users Management</h3>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\User::all() as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="role-badge {{ $user->role === 'admin' ? 'role-admin' : 'role-user' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 2rem; color: #999;">No users found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="books-section">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>Books Management</h3>
                <a href="{{ route('books.create') }}" class="add-book-btn" style="text-decoration: none; display: inline-block;">+ Add Book</a>
            </div>
            <table class="books-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Description</th>
                        <th>Published</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Book::orderBy('created_at', 'desc')->get() as $book)
                        <tr>
                            <td>{{ $book->id }}</td>
                            <td><a href="{{ route('books.show', $book->id) }}" style="color: #4361ee; text-decoration: none;">{{ $book->title }}</a></td>
                            <td>{{ $book->author ?? 'N/A' }}</td>
                            <td>{{ Str::limit($book->description, 50) ?? 'N/A' }}</td>
                            <td>{{ $book->published_at ? $book->published_at->format('M d, Y') : 'N/A' }}</td>
                            <td>
                                <a href="{{ route('books.edit', $book->id) }}" style="color: #4895ef; text-decoration: none; margin-right: 0.5rem;">Edit</a>
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this book?')" style="background: none; border: none; color: #ef4444; cursor: pointer; text-decoration: underline;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem; color: #999;">No books yet. <a href="{{ route('books.create') }}" style="color: #4361ee;">Add one now</a></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
