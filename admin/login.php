<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../config/db.php';

    $username = $_POST['username'];
    $password = $_POST['password'];

    // IMPORTANT: This query is vulnerable to SQL injection. 
    // It is kept as is based on the request to not change functionality,
    // but using prepared statements is highly recommended for security.
    $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $_SESSION['admin'] = $username;
        header("Location: index.php");
        exit(); // It's a good practice to exit after a header redirect.
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            color: #fff;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1;
        }

        .login-box {
            position: relative;
            z-index: 2;
            background: rgba(30, 30, 30, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            width: 400px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .login-box h2 {
            margin: 0 0 10px 0;
            font-size: 28px;
            font-weight: 600;
            color: #ffffff;
        }
        
        .login-box p {
            margin: 0 0 30px 0;
            color: #cccccc;
            font-size: 15px;
        }

        .input-container {
            position: relative;
            margin-bottom: 25px;
        }

        .input-container input {
            width: calc(100% - 40px);
            padding: 15px 20px 15px 50px;
            border: 1px solid #444;
            border-radius: 10px;
            outline: none;
            font-size: 16px;
            background-color: #2D2D2D;
            color: #fff;
            transition: border-color 0.3s ease;
        }
        
        .input-container input::placeholder {
            color: #888;
        }

        .input-container input:focus {
            border-color: #FF6B00;
        }

        .input-container i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #888;
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(90deg, #FF6B00, #FF8A29);
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 107, 0, 0.3);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 107, 0, 0.4);
        }

        .error {
            color: #ff6b6b;
            margin-top: 15px;
            font-size: 14px;
            font-weight: 500;
        }

        @media (max-width: 450px) {
            .login-box {
                width: 90%;
                padding: 35px 25px;
            }
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Welcome Back!</h2>
    <p>Sign in to access your dashboard</p>
    <form method="post" action="">
        <div class="input-container">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-container">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit">Login Securely</button>
        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
    </form>
</div>

</body>
</html>

