<?php
// DO NOT put session_start() here
// Session is already started in AuthController
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 380px;
            padding: 45px 35px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            color: #fff;
            text-align: center;
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            margin-bottom: 25px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 18px;
            border-radius: 10px;
            border: none;
            outline: none;
            font-size: 0.95rem;
        }

        input:focus {
            box-shadow: 0 0 0 2px rgba(255,255,255,0.4);
        }

        button {
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            border: none;
            background: #ffffff;
            color: #333;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .divider {
            margin: 20px 0;
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .google-btn button {
            background: #fff;
            color: #444;
            font-weight: 500;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>Welcome Back</h2>

    <!-- EMAIL LOGIN -->
    <form method="POST" action="index.php?action=emailLogin">
        <input type="email" name="email" placeholder="Email" required>
        
        <input type="password" name="password" placeholder="Password" required>
        
        <button type="submit">Login</button>
    </form>

    <div class="divider">OR</div>

    <!-- GOOGLE LOGIN BUTTON -->
    <div class="google-btn">
        <a href="index.php?action=googleLogin" style="text-decoration: none;">
            <button type="button">Continue with Google</button>
        </a>
    </div>

</div>

</body>
</html>