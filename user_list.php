<?php
$db = mysqli_connect("localhost", "root", "", "lab7");

if (!$db) {
    die("DB Connection Error: " . mysqli_connect_error());
}

// --- DELETE USER ---
if (isset($_GET['delete'])) {
    $delMatric = $_GET['delete'];
    mysqli_query($db, "DELETE FROM users WHERE matric='$delMatric'");
    header("Location: all_users.php");
    exit;
}

// --- FETCH USERS ---
$usersQuery = mysqli_query($db, "SELECT matric, name, accessLevel FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Users</title>
    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .table-wrapper {
            width: 80%;
            margin: 50px auto;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 16px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #878595ff;
            color: #fff;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #9793a3ff;
        }
        h1 {
            text-align: center;
            margin-top: 40px;
            color: #333;
        }
        a.btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            margin: 0 4px;
        }
        a.update {
            background: #28a745;
        }
        a.update:hover {
            background: #218838;
        }
        a.delete {
            background: #dc3545;
        }
        a.delete:hover {
            background: #c82333;
        }
        .add-user {
            display: block;
            width: 160px;
            margin: 20px auto;
            text-align: center;
            padding: 10px;
            background: #190c89ff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        .add-user:hover {
            background: #0a12afff;
        }
    </style>
</head>

<body>

<h1>Registered Users</h1>

<a class="add-user" href="register.php">Add New User</a>

<div class="table-wrapper">
    <table>
        <tr>
            <th>Matric</th>
            <th>Full Name</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>

        <?php while ($user = mysqli_fetch_assoc($usersQuery)) { ?>
            <tr>
                <td><?= htmlspecialchars($user['matric']); ?></td>
                <td><?= htmlspecialchars($user['name']); ?></td>
                <td><?= htmlspecialchars($user['accessLevel']); ?></td>
                <td>
                    <a class="btn update" href="update_user.php?matric=<?= $user['matric']; ?>">Update</a>
                    <a class="btn delete" href=delete_user.php?delete=<?= $user['matric']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
