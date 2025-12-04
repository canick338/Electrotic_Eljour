<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Электронный журнал КИТ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>

    <style>
        :root {
            --kit-blue: #0055A5;
            --kit-light: #E3F2FD;
        }



        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--kit-light);
            color: #333;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1 0 auto;
        }

        footer {
            background-color: var(--kit-blue);
            color: #fff;
            text-align: center;
            padding: 1rem 0;
            flex-shrink: 0;
        }

        .bg-kit-blue {
            background-color: var(--kit-blue) !important;
        }
    </style>
</head>
<body>

@include('partials.header')

<main class="container py-5">
    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} КИТ — Все права защищены
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
