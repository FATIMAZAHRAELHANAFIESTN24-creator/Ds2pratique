<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests</title>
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
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        h2 {
            color: #2064a6;
            margin-bottom: 2rem;
            font-size: 1.8rem;
        }
        .request-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(56, 132, 255, 0.1);
            margin-bottom: 1.5rem;
            border-left: 4px solid #4895ef;
        }
        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        .request-title {
            color: #2064a6;
            font-size: 1.2rem;
            font-weight: 600;
        }
        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-pending {
            background: #fef3c7;
            color: #b45309;
        }
        .status-approved {
            background: #d1fae5;
            color: #065f46;
        }
        .status-borrowed {
            background: #bfdbfe;
            color: #1e40af;
        }
        .status-returned {
            background: #e5e7eb;
            color: #374151;
        }
        .status-cancelled {
            background: #fee2e2;
            color: #7f1d1d;
        }
        .type-badge {
            display: inline-block;
            padding: 0.3rem 0.7rem;
            background: #e0e7ff;
            color: #2064a6;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-right: 0.5rem;
        }
        .request-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 1rem 0;
        }
        .detail-item {
            padding: 0.8rem;
            background: #f7fbff;
            border-radius: 6px;
        }
        .detail-label {
            color: #647799;
            font-size: 0.85rem;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }
        .detail-value {
            color: #2064a6;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .request-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        .btn {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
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
        .btn-danger {
            background: #fee2e2;
            color: #7f1d1d;
        }
        .btn-danger:hover {
            background: #fca5a5;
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
    </style>
</head>
<body>
    <div class="navbar">
        <h1>📋 My Requests</h1>
        <div class="nav-links">
            <a href="{{ route('books.index') }}">Catalog</a>
            <a href="{{ route('user.dashboard') }}">Dashboard</a>
            <a href="{{ route('user.favorites') }}">Favorites</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
    </div>

    <div class="container">
        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 6px; margin-bottom: 2rem;">
                {{ session('success') }}
            </div>
        @endif

        @if($requests->isEmpty())
            <div class="empty-state">
                <p>You have no borrow or reservation requests.</p>
                <a href="{{ route('books.index') }}">Browse books to make a request →</a>
            </div>
        @else
            @foreach($requests as $request)
                <div class="request-card">
                    <div class="request-header">
                        <div>
                            <a href="{{ route('books.show', $request->book->id) }}" style="text-decoration: none;">
                                <h3 class="request-title">{{ $request->book->title }}</h3>
                            </a>
                            <span class="type-badge">{{ ucfirst($request->request_type) }}</span>
                            <span class="status-badge status-{{ $request->status }}">
                                {{ ucfirst($request->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="request-details">
                        <div class="detail-item">
                            <div class="detail-label">Requested On</div>
                            <div class="detail-value">{{ $request->requested_at->format('M d, Y') }}</div>
                        </div>
                        @if($request->due_date)
                            <div class="detail-item">
                                <div class="detail-label">Due Date</div>
                                <div class="detail-value">{{ $request->due_date->format('M d, Y') }}</div>
                            </div>
                        @endif
                        @if($request->returned_at)
                            <div class="detail-item">
                                <div class="detail-label">Returned On</div>
                                <div class="detail-value">{{ $request->returned_at->format('M d, Y') }}</div>
                            </div>
                        @endif
                    </div>

                    <div class="request-actions">
                        <a href="{{ route('books.show', $request->book->id) }}" class="btn btn-primary">View Book</a>
                        @if($request->status === 'pending')
                            <form action="{{ route('requests.cancel', $request->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Cancel this request?')" class="btn btn-danger">Cancel Request</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="pagination">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</body>
</html>
