<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Young Flowers</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
    <style>
        body { font-family: 'Poppins', sans-serif; margin: 0; background: #f8f8f8; }
        nav { background: #fff; padding: 15px 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        nav a { margin: 0 10px; text-decoration: none; color: #333; }
        nav a:hover { color: green; }
        .logo { font-weight: 600; color: green; }
        .content { padding: 30px; }
    </style>
</head>
<body>
    <nav>
        <div class="logo"> 🌸 Young Flowers 🌸 </div>
        <div>
            <a href="/">Home</a>
            <a href="/catalog">Catalog</a>
            <a href="/about">About</a>
            <a href="/contact">Contact</a>
        </div>
    </nav>
    <div class="content">
        @yield('content')
    </div>
</body>
</html>

