<?php
session_start();
include('config.php'); // make sure $conn is your mysqli connection

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            $message = "<p class='success'>Login successful! Hello, <b>$username</b>.</p>";
        } else {
            $message = "<p class='error'>Incorrect password. Please try again or <a href='#'>Forgot Password?</a></p>";
        }
    } else {
        $message = "<p class='error'>Username not found.</p>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, #6fb1fc 0%, #4364f7 50%, #1e3c72 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
            color: #fff;
        }

        h2 {
            color: #fff;
            margin-bottom: 25px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin: 12px 0 20px;
            border: none;
            border-radius: 8px;
            outline: none;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.85);
            transition: all 0.3s ease;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            background: #fff;
            box-shadow: 0 0 5px #00aaff;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 242, 254, 0.3);
        }

        .error, .success {
            font-size: 14px;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 6px;
        }

        .error {
            background: rgba(255, 0, 0, 0.15);
            color: #ff6b6b;
        }

        .success {
            background: rgba(0, 255, 0, 0.15);
            color: #8cff8c;
        }

        .forgot-password {
            display: block;
            margin-top: 8px;
            color: #00f2fe;
            text-decoration: none;
            font-size: 14px;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        p {
            margin-top: 15px;
            font-size: 14px;
            color: #e0e0e0;
        }

        a {
            color: #00f2fe;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 400px) {
            .login-container {
                width: 90%;
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Login here</h2>

        <?php
        if (!empty($message)) {
            echo $message;
        }
        ?>

        <form method="POST" action="">
            <input type="text" id="username" name="username" placeholder="Username" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <a href="#" class="forgot-password">Forgot Password?</a>
        <p>Don’t have an account? <a href="register.php">Register here</a></p>
    </div>

</body>
</html>
