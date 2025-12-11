<?php
session_start();
include "db.php";

if (isset($_POST['signInBtn'])) {
    $userMatric = $_POST['matric'];
    $userPass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric='$userMatric' AND password='$userPass'";
    $res = mysqli_query($connect, $sql);

    if (mysqli_num_rows($res) == 1) {
        $_SESSION['user'] = $userMatric;
        header("Location: user_list.php"); // redirect after login
        exit;
    } else {
        $loginError = "Invalid Matric or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <style>
        body {
            background: #240aa5ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            width: 380px;
            margin: 80px auto;
            background: #826fc5ff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #bbb;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: #220188ff;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 15px;
        }
        .btn:hover {
            background: #005fa3;
        }
        .signup-link {
            text-align: center;
            margin-top: 12px;
        }
        .signup-link a {
            color: #007acc;
            text-decoration: none;
        }
        .signup-link a:hover {
            text-decoration: underline;
        }
        .error-msg {
            color: red;
            text-align: center;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login</h2>

    <?php if(isset($loginError)) echo "<p class='error-msg'>$loginError</p>"; ?>

    <form method="POST">
        <input type="text" name="matric" placeholder="Enter Matric" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button class="btn" name="signInBtn">Sign In</button>

        <div class="signup-link">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </form>
</div>

</body>
</html>
