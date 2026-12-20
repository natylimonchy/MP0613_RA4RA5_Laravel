<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies List</title>

        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

        <style>
        body {
            background-color: #f5f5f5;
        }

        .card-header {
            background-color: #7a1c2c;
            color: white;
        }

        .btn-enviar {
            background-color: #7a1c2c;
            color: white;
        }
    </style>
</head>

<body>

    @section('header')
        <header>
            <img src="{{ asset('img/header.png') }}" alt="Cabecera" class="d-block w-100">
        </header>
    @show

    <div class="container my-4">
        @yield('content')
    </div>

    @section('footer')
        <footer>
            <img src="{{ asset('img/footer.jpeg') }}" alt="Pie de página" class="d-block w-100">
        </footer>
    @show

    <!-- Add Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>

</html>