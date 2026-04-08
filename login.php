<?php
$conn = new mysqli('localhost', 'root', '', 'restaurant_db');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $username, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            // Redirect based on role from DB
            if ($role === 'admin') {
                header('Location: dorkari_update/index.html');
            } elseif ($role === 'manager') {
                header('Location: dorkari-manager (2)/index.html');
            } elseif ($role === 'customer') {
                header('Location: index.php');
            } else {
                echo "<p class='error'>Unknown role.</p>";
            }
            exit();
        } else {
            echo "<p class='error'>Incorrect password.</p>";
        }
    } else {
        echo "<p class='error'>User not found.</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="text" name="role" placeholder="role" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
            <p>Don't have an account? <a href="signup.php">Signup here</a></p>
        </form>
    </div>
</body>
</html>
