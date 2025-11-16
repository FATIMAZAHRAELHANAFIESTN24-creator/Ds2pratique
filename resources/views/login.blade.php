<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Login</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background: linear-gradient(110deg, #dbe8fd 0%, #ffffff 100%);
            font-family: 'Inter', sans-serif;
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            padding: 38px 32px 32px 32px;
            border-radius: 20px;
            box-shadow: 0 6px 32px rgba(56, 132, 255, 0.14);
            min-width: 320px;
        }
        .login-card h2 {
            font-size: 1.78rem;
            color: #2064a6;
            text-align: center;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .form-group {
            margin-bottom: 19px;
        }
        .form-group label {
            display: block;
            color: #3d4e6b;
            margin-bottom: 6px;
            font-size: 0.99rem;
        }
        .form-group input {
            width: 100%;
            padding: 12px 12px;
            border: 1.1px solid #bdd4f6;
            border-radius: 8px;
            font-size: 1.02rem;
            background: #f7fbff;
            transition: border 0.14s;
        }
        .form-group input:focus {
            border-color: #2563eb;
            background: #eaf3fe;
            outline: none;
        }
        .login-btn {
            width: 100%;
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.12rem;
            font-weight: 600;
            padding: 11px 0;
            cursor: pointer;
            transition: background 0.18s;
        }
        .login-btn:hover {
            background: linear-gradient(90deg, #4361ee, #4895ef);
        }
        .link-row {
            margin-top: 18px;
            text-align: center;
            font-size: 0.95rem;
            color: #647799;
        }
        .link-row a {
            color: #4361ee;
            text-decoration: none;
            margin-left: 5px;
        }
        .link-row a:hover {
            text-decoration: underline;
        }
        @media (max-width: 500px) {
            .login-card {
                min-width: unset;
                padding: 18px 3vw 12px 3vw;
                border-radius: 12px;
            }
            .login-card h2 {
                font-size: 1.11rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Login to Your Account</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <button type="submit" class="login-btn">Login</button>
        </form>
        <div class="link-row">
            Don't have an account?
            <a href="{{ route('register') }}">Sign Up</a>
        </div>
    </div>
</body>
</html>
