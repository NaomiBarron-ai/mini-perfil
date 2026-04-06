<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mini Perfil</title>

    <!-- Fuente -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #ffe4ec, #f3e8ff);
            min-height: 100vh;
        }

        header {
            text-align: center;
            padding: 20px;
            font-weight: 600;
            color: #7b5e7b;
            letter-spacing: 2px;
        }

        .container {
            max-width: 420px;
            margin: auto;
            padding: 10px;
        }

        .card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(10px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 {
            text-align: center;
            color: #a36d8f;
        }

        label {
            font-size: 14px;
            color: #7a6a6a;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border-radius: 12px;
            border: 1px solid #eee;
            margin-top: 5px;
            margin-bottom: 10px;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: #f8c8dc;
            box-shadow: 0 0 8px rgba(248, 200, 220, 0.6);
        }

        .error {
            color: #d63384;
            font-size: 12px;
            margin-bottom: 8px;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #f8c8dc, #e0bbff);
            color: #5a4a4a;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .mensaje {
            margin-top: 15px;
            padding: 12px;
            border-radius: 12px;
            text-align: center;
            background: #ffe4ec;
            color: #a36d8f;
            font-weight: 600;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #a36d8f;
        }

        a:hover {
            text-decoration: underline;
        }

    </style>
</head>

<body>

<header>
    ✨ Mini Perfil ✨
</header>

<div class="container">
    @yield('contenido')
</div>

</body>
</html>