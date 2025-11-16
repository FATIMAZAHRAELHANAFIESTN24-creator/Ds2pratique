<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Library</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,700&display=swap" rel="stylesheet">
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
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        h2 {
            color: #2064a6;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        .profile-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(56, 132, 255, 0.1);
            margin-bottom: 2rem;
        }
        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #4895ef, #4361ee);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
        }
        .profile-info h3 {
            color: #2064a6;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        .profile-info p {
            color: #647799;
            margin: 0.3rem 0;
        }
        .info-group {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e0e7ff;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            margin: 0.8rem 0;
            color: #3d4e6b;
        }
        .info-label {
            font-weight: 600;
            color: #2064a6;
        }
        .actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        .btn {
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: linear-gradient(90deg, #4361ee, #4895ef);
        }
        .btn-secondary {
            background: #e0e7ff;
            color: #2064a6;
        }
        .btn-secondary:hover {
            background: #c7d2fe;
        }
        .welcome-section {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(56, 132, 255, 0.1);
            margin-bottom: 2rem;
        }
        .welcome-section h3 {
            color: #2064a6;
            margin-bottom: 1rem;
        }
        .welcome-section p {
            color: #647799;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📚 Library User Dashboard</h1>
        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>

    <div class="container">
        <h2>Welcome, {{ Auth::user()->name }}!</h2>

        <div class="welcome-section">
            <h3>Hello 👋</h3>
            <p>Welcome to the Library Management System! You are logged in as a standard user. Here you can view your profile information and manage your library activities.</p>
        </div>

        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="profile-info">
                    <h3>{{ Auth::user()->name }}</h3>
                    <p>{{ Auth::user()->email }}</p>
                    <p style="margin-top: 0.8rem; font-size: 0.9rem; color: #4895ef;">Standard User Account</p>
                </div>
            </div>

            <div class="info-group">
                <h4 style="color: #2064a6; margin-bottom: 1rem;">Account Information</h4>
                <div class="info-item">
                    <span class="info-label">Member Since:</span>
                    <span>{{ Auth::user()->created_at->format('M d, Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Account Type:</span>
                    <span style="text-transform: capitalize;">{{ Auth::user()->role }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email Status:</span>
                    <span>{{ Auth::user()->email_verified_at ? 'Verified' : 'Not Verified' }}</span>
                </div>
            </div>

            <div class="actions">
                <a href="{{ route('books.index') }}" class="btn">📚 Browse Books</a>
                <a href="{{ route('user.favorites') }}" class="btn btn-secondary">❤️ My Favorites</a>
                <a href="{{ route('user.requests') }}" class="btn btn-secondary">📋 My Requests</a>
            </div>
        </div>
    </div>
</body>
</html>
