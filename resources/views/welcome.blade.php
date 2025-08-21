<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NepGen</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .header {
            text-align: center;
            color: #1a3c34;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            animation: bounceIn 1.5s ease-out;
        }

        .header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: textPop 1.2s ease-in-out infinite alternate;
        }

        .header p {
            font-size: 1.3rem;
            animation: slideIn 1.8s ease-out;
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.3);
                opacity: 0;
            }

            50% {
                transform: scale(1.05);
                opacity: 0.7;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes textPop {
            0% {
                transform: scale(1);
                text-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
            }

            100% {
                transform: scale(1.1);
                text-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
            }
        }

        @keyframes slideIn {
            0% {
                transform: translateY(100px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @media (max-width: 600px) {
            .header h1 {
                font-size: 2rem;
            }

            .header p {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>NepGen</h1>
        <p>We are committed to providing you with the best possible service.</p>
    </div>
</body>

</html>
