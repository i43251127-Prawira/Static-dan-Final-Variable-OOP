<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Praktikum OOP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 {
            color: white;
            margin-top: 40px;
            font-size: 36px;
            letter-spacing: 1px;
        }

        p {
            color: #ddd;
            margin-top: 10px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            width: 90%;
            max-width: 1000px;
            margin-top: 50px;
        }

        .card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            color: white;
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .card:hover {
            transform: translateY(-10px) scale(1.03);
        }

        .icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        a {
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            border-radius: 10px;
            background: white;
            color: #4f46e5;
            font-weight: bold;
            transition: 0.3s;
        }

        a:hover {
            background: #ddd;
        }

        footer {
            margin-top: auto;
            padding: 20px;
            color: #ccc;
            font-size: 14px;
        }
    </style>
</head>
<body>

<h1>📚 Praktikum OOP</h1>
<p>Dashboard Tugas PHP - Static & Final</p>

<div class="container">

    <div class="card">
        <div class="icon">🔢</div>
        <h3>Static</h3>
        <a href="static.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">➕</div>
        <h3>Static Method</h3>
        <a href="static_method.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">🔒</div>
        <h3>Final Class</h3>
        <a href="final_class.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">⚙️</div>
        <h3>Final Method</h3>
        <a href="final_method.php">Open</a>
    </div>

    <div class="card">
        <div class="icon">🛒</div>
        <h3>Sistem Produk</h3>
        <a href="Sistem%20Produk.php">Open</a>
    </div>

</div>

<footer>
    © 2026 Prawira Jaya | Politeknik Negeri Jember
</footer>

</body>
</html>