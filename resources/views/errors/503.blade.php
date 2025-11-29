<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We'll Be Right Back</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f5f6fa;
            color: #2f3640;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            height: 100vh;
            margin: 0;
            text-align: center;
        }

        .container {
            max-width: 500px;
            padding: 20px;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #273c75;
        }

        p {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .loader {
            border: 6px solid #dcdde1;
            border-top: 6px solid #273c75;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        footer {
            font-size: 0.9rem;
            color: #718093;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="loader"></div>
        <h1>We'll Be Right Back!</h1>
        <p>Our website is currently undergoing scheduled maintenance.<br>
            We’ll be back shortly. Thank you for your patience!</p>

    </div>
</body>

</html>
