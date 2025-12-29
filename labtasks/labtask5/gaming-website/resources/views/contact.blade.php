<!DOCTYPE html>
<html>
<head>
    <title>Gaming Website - Contact</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #020617;
            color: white;
            text-align: center;
        }

        nav {
            background-color: #1e293b;
            padding: 15px;
        }

        nav a {
            color: #38bdf8;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }

        nav a:hover {
            color: #facc15;
        }

        .container {
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>

    <div class="container">
        <h1>📞 Contact Us</h1>
        <p>Email: support@gamingworld.com</p>
        <p>Phone: +92-300-1234567</p>
    </div>

</body>
</html>
