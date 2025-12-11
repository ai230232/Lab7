<?php
session_start();
include "db.php";

// Redirect if user not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Get user data
$userMatric = $_GET['matric'];
$result = mysqli_query($connect, "SELECT * FROM users WHERE matric='$userMatric'");
$currentUser = mysqli_fetch_assoc($result);

// Update user info
if (isset($_POST['saveBtn'])) {
    $newName = $_POST['name'];
    $newRole = $_POST['role'];

    mysqli_query($connect, 
        "UPDATE users SET name='$newName', accessLevel='$newRole' WHERE matric='$userMatric'"
    );

    header("Location: user_list.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body {
            background-color: #e3edf4;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .edit-box {
            width: 400px;
            background: #ffffff;
            padding: 30px;
            margin: 70px auto;
            border-radius: 14px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        input[type="text"],
        select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #bbb;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: #220787ff;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 15px;
        }
        .btn:hover {
            background: #218838;
        }
        label {
            font-weight: 600;
            display: block;
            margin-top: 12px;
        }
    </style>
</head>
<body>

<div class="edit-box">
    <h2>Edit User</h2>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($currentUser['name']); ?>" required>

        <label>Access Level</label>
        <select name="role" required>
            <option value="student" <?= $currentUser['accessLevel']=='student'?'selected':'';?>>Student</option>
            <option value="lecturer" <?= $currentUser['accessLevel']=='lecturer'?'selected':'';?>>Lecturer</option>
        </select>

        <button class="btn" type="submit" name="saveBtn">Save Changes</button>
    </form>
</div>

</body>
</html>
