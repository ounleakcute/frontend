<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background: white;
            padding: 40px;
            border-radius: 16px;
            width: 380px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }
        h1 { color: #2563eb; }
        .info {
            background: #eff6ff;
            padding: 15px;
            border-radius: 8px;
            margin: 12px 0;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            background: #2563eb;
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Welcome to Dashboard!</h1>
        <p>Login Successful 🎉</p>

        <div class="info">
            <strong>Name:</strong> {{ $name }}
        </div>

        <div class="info">
            <strong>Email:</strong> {{ $email }}
        </div>

        <a href="http://localhost:3000">Logout</a>
    </div>
</body>
</html>