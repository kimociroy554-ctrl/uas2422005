<?php
include 'koneksi.php';
$msg = "";
if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) { 
        $msg = "Username sudah terdaftar!"; 
    } else {
        mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
        header("Location: login.php?status=success");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Join Guard Arena</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins&display=swap" rel="stylesheet">
    <style>
        body { background: #121212; color: white; font-family: 'Poppins'; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #1e1e1e; padding: 40px; border-radius: 15px; border-top: 5px solid #FF6B00; width: 320px; text-align: center; }
        h1 { font-family: 'Bebas Neue'; font-size: 3rem; color: #FF6B00; margin: 0; }
        input { width: 100%; padding: 12px; margin: 10px 0; background: #2d2d2d; border: 1px solid #444; border-radius: 8px; color: white; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #FF6B00; border: none; color: white; font-family: 'Bebas Neue'; font-size: 1.5rem; border-radius: 8px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h1>SIGN UP</h1>
        <p style="color:red; font-size:0.8rem;"><?= $msg ?></p>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">DAFTAR</button>
        </form>
        <p style="font-size: 0.8rem; margin-top: 15px;">Sudah punya akun? <a href="login.php" style="color:#FF6B00; text-decoration:none;">Login</a></p>
    </div>
</body>
</html>