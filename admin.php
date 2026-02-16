<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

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
    max-width:800px;
    margin:60px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
    line-height:1.8;
}

h2 {
    text-align:center;
    color:#5a67d8;
}

.logout {
    display:block;
    width:120px;
    margin:30px auto 0;
    text-align:center;
    padding:10px;
    background:#e53e3e;
    color:white;
    text-decoration:none;
    border-radius:8px;
}
</style>
</head>

<body>

<div class="navbar">Student Management System</div>

<div class="container">

<h2>Welcome <?php echo $_SESSION["user"]; ?></h2>

<p>
This secure administrative dashboard allows authorized users to manage
the student information system safely. Access is restricted to
authenticated users only.
</p>

<p>
The system is protected against SQL injection and uses encrypted
passwords to ensure data security.
</p>

<a class="logout" href="logout.php">Logout</a>

</div>

</body>
</html>
