<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DemoApp — Timer Quiz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .stopwatch {
            font-size: 3em; /* Increased font size for the stopwatch */
            text-align: center;
            margin-bottom: 10px;
        }
        h1 {
            color: #ff6f61;
            font-size: 2.5em;
            margin: 0;
        }
        p {
            font-size: 1.5em;
            text-align: center;
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        #countdown {
            font-weight: bold;
            color: #ff6f61; /* Highlight countdown number */
        }
    </style>
</head>
<body>
    <div class="stopwatch">⏱️</div>
    <h1>Timer Active</h1>
    <p>Next question in <span id="countdown">10</span> seconds!</p>
    <script>
        let timeLeft = 10;
        const timer = setInterval(() => {
            document.getElementById('countdown').textContent = --timeLeft;
            if (timeLeft <= 0) {
                clearInterval(timer);
                alert("Time's up!"); // Alert when time is up
            }
        }, 1000);
    </script>
</body>
</html>