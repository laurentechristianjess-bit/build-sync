<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Build Sync</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0e6d2;
            font-family: 'Tahoma', sans-serif;
            color: #3a2f1f;
        }

        .table thead {
            background-color: #d4c4a8;
            color: #3a2f1f;
        }

        .table-hover tbody tr:hover {
            background-color: #5b472f;
            color: #fffbe0;
        }

        .btn-dark {
            background-color: #3a2f1f;
            border-color: #3a2f1f;
        }

        .btn-dark:hover {
            background-color: #5b472f;
            border-color: #5b472f;
        }

        /* Modal styling */
        .modal-content {
            background-color: #fffbe0;
            color: #3a2f1f;
        }

        .modal-header,
        .modal-footer {
            background-color: #d4c4a8;
            color: #3a2f1f;
        }

        .modal-header h5 {
            font-weight: bold;
        }

        @yield('styles')
    </style>
</head>

<body>
    <div class="container">
        @yield('content')

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    @yield('scripts')


</body>

</html>
