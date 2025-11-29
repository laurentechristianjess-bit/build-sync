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
        .modal-dialog {
            max-width: 500px;
            /* default modal width */
            margin: 1.75rem auto;
            /* top & bottom spacing */
        }

        @media (max-width: 768px) {
            .modal-dialog {
                max-width: 90%;
                /* take almost full width on mobile */
                margin: 10px auto;
                /* reduce top/bottom spacing */
            }

            .modal-content {
                border-radius: 6px;
                padding: 15px;
                overflow-y: auto;
                /* scroll if content too long */
                max-height: calc(100vh - 40px);
                /* prevent modal overflow */
            }

            .modal-header,
            .modal-footer {
                padding: 10px 15px;
            }

            .modal-body {
                padding: 10px 0;
                font-size: 0.95rem;
                /* slightly smaller font on mobile */
            }

            /* Make close button bigger and easier to tap */
            .modal-header .btn-close {
                padding: 0.5rem;
                margin: -0.5rem -0.5rem -0.5rem auto;
            }
        }

        /* Optional: smooth scroll inside modal body */
        .modal-body {
            overflow-y: auto;
        }

        @yield('styles')
    </style>
</head>

<body>
    <div class="container">
        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    @yield('scripts')

</body>

</html>
