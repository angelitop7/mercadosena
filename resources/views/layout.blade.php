<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css"
    rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHT]7GptT4jmndRuHDT" crossorigin="anonymous">
    @yield('css')
    <title>Document</title>
</head>
<body>
    <div class="container">
    <a href="({ url('/) }}">Inicio</a>
    <a href="{{ url('categorias') }}">Categorias</a>
    @yield('content')
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/
    bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlwQ/
    Qqz246c6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
    @yield('js')
</body>
</html>