<?php
session_start();
require "db_connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = mysqli_prepare($connection,
        "SELECT password FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION["user"] = $username;
        header("Location: admin.php");
        exit();

    } else {
        $error = "Invalid username or password";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body {
    margin:0;
    font-family:'Segoe UI';
    background: linear-gradient(135deg,#667eea,#764ba2);
}

.navbar {
    background: rgba(0,0,0,0.2);
    color:white;
    text-align:center;
    padding:15px;
    font-size:22px;
}

.container {
    display:flex;
    justify-content:center;
    align-items:center;
    height:85vh;
}

.box {
    background:white;
    padding:40px;
    border-radius:15px;
    width:360px;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
    text-align:center;
}

input {
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

button {
    width:100%;
    padding:12px;
    background:#5a67d8;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

.error { color:red; }
a { color:#5a67d8; text-decoration:none; }
</style>
</head>

<body>

<div class="navbar">Student Management System</div>

<div class="container">
<div class="box">

<h2>Login</h2>

<?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>
</form>

<p>No account? <a href="register.php">Register</a></p>

</div>
</div>

</body>
</html>
