<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Tahoma', sans-serif;
            background-color: #f0e6d2;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* === Header === */
        header {
            background-color: #d4c4a8;
            padding: 10px 20px;
            position: relative;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .company-name {
            font-weight: bold;
            font-size: 1.5rem;
            color: #3a2f1f;
        }

        .login-form {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .login-form input {
            width: 140px;
            height: 28px;
            font-size: 13px;
            padding: 4px 6px;
            border: 1px solid #999;
            border-radius: 2px;
            background-color: #fffbe0;
        }

        .login-form .btn {
            height: 30px;
            padding: 0 10px;
            font-size: 13px;
            background-color: #3a2f1f;
            color: #fff;
            border: 1px solid #3a2f1f;
            border-radius: 2px;
            cursor: pointer;
        }

        .login-form .btn:hover {
            background-color: #5b472f;
            border-color: #5b472f;
        }

        .alert-theme-error {
            background-color: #d4c4a8;
            color: #3a2f1f;
            border: 1px solid #3a2f1f;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-weight: bold;
            text-align: center;
        }

        /* Main content */
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            text-align: center;
        }

        main h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        main p {
            font-size: 1.2rem;
        }

        /* Footer */
        footer {
            background-color: #d4c4a8;
            color: #3a2f1f;
            text-align: center;
            padding: 10px 0;
            font-size: 0.85rem;
        }

        /* === Responsive for mobile === */
        @media (max-width: 768px) {
            header {
                height: auto;
                flex-direction: column;
                align-items: center;
                gap: 8px;
            }

            .company-name {
                font-size: 1.3rem;
            }

            .login-form {
                flex-direction: column;
                width: 100%;
                align-items: center;
            }

            .login-form input {
                width: 90%;
                margin-bottom: 5px;
                font-size: 14px;
            }

            .login-form .btn {
                width: 95%;
                font-size: 14px;
            }

            .alert-theme-error {
                width: 90%;
                margin: 0 auto 15px auto;
            }

            main h1 {
                font-size: 1.5rem;
            }

            main p {
                font-size: 1rem;
            }
        }

        @yield('styles')
    </style>

</head>


<body>
    @yield('content')

</body>

</html>
