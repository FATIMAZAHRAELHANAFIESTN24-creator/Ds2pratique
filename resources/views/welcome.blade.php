<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our Library</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(120deg, #c3e0ff 0%, #ffffff 100%);
        }
        .center-box {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .welcome-card {
            background: #fff;
            padding: 44px 38px 38px 38px;
            border-radius: 22px;
            box-shadow: 0 8px 48px rgba(56, 132, 255, 0.16), 0 1.5px 5px rgba(30,53,100,0.07);
            text-align: center;
            min-width: 350px;
        }
        .welcome-card h1 {
            font-size: 2.45rem;
            font-weight: 700;
            color: #2166c6;
            margin-bottom: 12px;
        }
        .welcome-card p {
            font-size: 1.08rem;
            color: #536181;
            margin-bottom: 32px;
        }
        .buttons {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-bottom: 34px;
        }
        .btn {
            padding: 12px 34px;
            font-size: 1.08rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: background .16s, color .16s;
            box-shadow: 0 2px 12px rgba(56,132,255,0.07);
        }
        .btn.login {
            background: #fff;
            color: #4895ef;
            border: 2px solid #4895ef;
        }
        .btn.login:hover {
            background: #e8f1fc;
            color: #2176c8;
        }
        .btn.signup {
            background: linear-gradient(90deg, #4895ef, #4361ee);
            color: #fff;
            border: none;
        }
        .btn.signup:hover {
            background: linear-gradient(90deg, #4361ee, #4895ef);
        }
        .welcome-books {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            justify-content: center;
            margin-top: 16px;
        }
        .book-mini {
            background: #f2f8fe;
            padding: 10px 12px;
            border-radius: 12px;
            box-shadow: 0 1.5px 6px rgba(56,132,255,0.07);
            text-align: left;
            display: flex;
            align-items: center;
        }
        .book-mini img {
            width: 40px;
            height: 56px;
            object-fit: cover;
            border-radius: 6px;
            margin-right: 14px;
        }
        .book-mini-title {
            font-size: 1.01rem;
            color: #2762bf;
            font-weight: bold;
        }
        .book-mini-author {
            font-size: 0.95rem;
            color: #647799;
        }
        @media (max-width: 500px) {
            .welcome-card {
                min-width: unset;
                width: 98vw;
                padding: 23px 3vw;
                border-radius: 10px;
            }
            .welcome-card h1 {
                font-size: 1.5rem;
            }
            .welcome-books {
                grid-template-columns: 1fr;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="center-box">
        <div class="welcome-card">
            <h1>Welcome to the Library</h1>
            <p>Explore thousands of books and unlock new worlds.<br>Start your journey now!</p>
            <div class="buttons">
                <a href="{{ route('login') }}"><button class="btn login">Login</button></a>
                <a href="{{ route('register') }}"><button class="btn signup">Sign Up</button></a>
            </div>
            <div class="welcome-books">
                <div class="book-mini">
                    <img src="https://covers.openlibrary.org/b/id/8231856-L.jpg" alt="1984">
                    <div>
                        <div class="book-mini-title">1984</div>
                        <div class="book-mini-author">George Orwell</div>
                    </div>
                </div>
                <div class="book-mini">
                    <img src="https://covers.openlibrary.org/b/id/8271856-L.jpg" alt="Mockingbird">
                    <div>
                        <div class="book-mini-title">To Kill a Mockingbird</div>
                        <div class="book-mini-author">Harper Lee</div>
                    </div>
                </div>
                <div class="book-mini">
                    <img src="https://covers.openlibrary.org/b/id/8284602-L.jpg" alt="Gatsby">
                    <div>
                        <div class="book-mini-title">The Great Gatsby</div>
                        <div class="book-mini-author">F. Scott Fitzgerald</div>
                    </div>
                </div>
                <div class="book-mini">
                    <img src="https://covers.openlibrary.org/b/id/8226191-L.jpg" alt="Pride">
                    <div>
                        <div class="book-mini-title">Pride and Prejudice</div>
                        <div class="book-mini-author">Jane Austen</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
