<?php
session_start();
include "db.php";

// --- Only process if form submitted ---
if (isset($_POST['registerBtn'])) {

    // Use isset to avoid undefined index warnings
    $matric = isset($_POST['matric']) ? $_POST['matric'] : '';
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $role = isset($_POST['role']) ? $_POST['role'] : '';

    // Simple check to ensure fields are not empty
    if ($matric && $name && $password && $role) {
        $sql = "INSERT INTO users (matric, name, password, accessLevel)
                VALUES ('$matric', '$name', '$password', '$role')";

        if (mysqli_query($connect, $sql)) {
            echo "<script>alert('User Registered Successfully!');</script>";
        } else {
            echo "Error: " . mysqli_error($connect);
        }
    } else {
        echo "<script>alert('Please fill in all fields.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body {
            background-color: #0095ffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .register-box {
            width: 400px;
            margin: 70px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        label {
            display: block;
            font-weight: 600;
            margin-top: 12px;
        }
        input[type="text"], input[type="password"], select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border-radius: 8px;
            border: 1px solid #bbb;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: #230981ff;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 15px;
        }
        .btn:hover {
            background: #0a0382ff;
        }
        .login-link {
            text-align: center;
            margin-top: 12px;
        }
        .login-link a {
            color: #23098dff;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-box">
    <h2>Create Account</h2>

    <form method="POST">
        <label>Matric Number</label>
        <input type="text" name="matric" placeholder="Enter Matric" required>

        <label>Full Name</label>
        <input type="text" name="name" placeholder="Enter Full Name" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter Password" required>

        <label>Access Level</label>
        <select name="role" required>
            <option value="">-- Select Role --</option>
            <option value="student">Student</option>
            <option value="lecturer">Lecturer</option>
        </select>

        <button class="btn" type="submit" name="registerBtn">Register</button>

        <div class="login-link">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </form>
</div>

</body>
</html>
