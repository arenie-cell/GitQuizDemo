<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DemoApp — Leaderboard</title>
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
        .trophy {
            font-size: 3em; /* Increased font size for the trophy */
            text-align: center;
            margin-bottom: 10px;
        }
        h1 {
            color: #ff6f61;
            font-size: 2.5em;
            margin: 0;
        }
        ol {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            list-style-type: none;
            width: 300px;
        }
        li {
            padding: 10px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 1.2em;
        }
        li:last-child {
            border-bottom: none;
        }
        p {
            margin-top: 20px;
            font-size: 1em;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="trophy">🏆</div>
    <h1>Top Players</h1>
    <ol>
        <li>Alex — 9500 pts</li>
        <li>Jamie — 8700 pts</li>
        <li>Taylor — 8200 pts</li>
    </ol>
    <p>This is a mock leaderboard. Real one would use a database!</p>
</body>
</html>