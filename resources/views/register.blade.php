<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Registration</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background: linear-gradient(109deg, #e3f0fe 0%, #ffffff 100%);
            font-family: 'Inter', sans-serif;
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
        }
        .register-card {
            background: #fff;
            padding: 35px 32px 29px 32px;
            border-radius: 20px;
            box-shadow: 0 6px 32px rgba(56, 132, 255, 0.14);
            min-width: 325px;
        }
        .register-card h2 {
            text-align: center;
            font-size: 1.72rem;
            margin-bottom: 12px;
            font-weight: 700;
            color: #2368c8;
        }
        .form-group {
            margin-bottom: 17px;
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
        .register-btn {
            width: 100%;
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.11rem;
            font-weight: 600;
            padding: 11px 0;
            cursor: pointer;
            transition: background 0.18s;
        }
        .register-btn:hover {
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
            .register-card {
                min-width: unset;
                padding: 14px 3vw 9px 3vw;
                border-radius: 12px;
            }
            .register-card h2 {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-card">
        <h2>Create Account</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" required autofocus>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>
            <button type="submit" class="register-btn">Sign Up</button>
        </form>
        <div class="link-row">
            Already have an account?
            <a href="{{ route('login') }}">Login</a>
        </div>
    </div>
</body>
</html>
