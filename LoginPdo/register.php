<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $biografi = $_POST['biografi'];

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, biografi) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$name, $email, $password, $biografi])) {
        header("Location: login.php");
    }
}
?>
<form method="POST">
    <h2>Register</h2>
    <input type="text" name="name" placeholder="Nama" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <textarea name="biografi" placeholder="Biografi"></textarea><br>
    <button type="submit">Daftar</button>
</form>
<a href="login.php">Sudah punya akun? Login</a>