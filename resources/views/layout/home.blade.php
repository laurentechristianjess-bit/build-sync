<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <title>Document</title>

    <style>
        /* Home Style. */
        .home-body {
            background-color: rgba(255, 251, 224, 0.9);
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px
        }

        .hero {
            background-color: #d4c4a8;
            padding: 60px 20px;
            text-align: center;
            border-bottom: 3px solid #b09a7b;
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: bold;
            color: #3a2f1f;
        }

        .hero p {
            font-size: 1.1rem;
            color: #5b472f;
        }

        .trust-section {
            background-color: #fffbe0;
            padding: 50px 20px;
            text-align: center;
        }

        .trust-section h2 {
            margin-bottom: 30px;
            color: #3a2f1f;
        }

        .trust-icons i {
            font-size: 2rem;
            color: #3a2f1f;
            margin: 0 15px;
        }

        .testimonial {
            background-color: #d4c4a8;
            border-left: 4px solid #3a2f1f;
            padding: 20px;
            margin: 20px auto;
            width: 80%;
            border-radius: 6px;
        }

        .testimonial p {
            font-style: italic;
            margin-bottom: 10px;
        }

        footer {
            background-color: #d4c4a8;
            color: #3a2f1f;
            text-align: center;
            padding: 15px 0;
            margin-top: 50px;
        }

        @yield('styles')
    </style>
</head>

<body>

    <div class="container">

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('script')
</body>

</html>
