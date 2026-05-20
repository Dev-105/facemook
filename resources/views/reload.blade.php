<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reload</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            background: #667eea;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .reload {
            text-align: center;
            color: white;
        }

        .dots {
            display: inline-block;
            animation: bounce 1.4s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
    </style>
</head>
<body>
    <div class="reload">
        <h1>Reloading<span class="dots">...</span></h1>
        <p>Page is refreshing</p>
    </div>

    <!-- <script>
        setTimeout(() => location.reload(), 1000);
    </script> -->
</body>
</html>