<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $biografi = $_POST['biografi'];
    
    $stmt = $pdo->prepare("UPDATE users SET name = ?, biografi = ? WHERE id = ?");
    $stmt->execute([$name, $biografi, $_SESSION['user_id']]);
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$currentUser = $stmt->fetch();
?>

<h2>Main Profile</h2>
<p>Welcome Back, Sir <strong><?= htmlspecialchars($currentUser['name']) ?></strong></p>
<p>Your Email: <?= $currentUser['email'] ?></p>
<p>We have a lot of task to do </p>

<h3>Edit Profile</h3>
<form method="POST">
    Nama: <input type="text" name="name" value="<?= $currentUser['name'] ?>"><br>
    Biografi: <textarea name="biografi"><?= $currentUser['biografi'] ?></textarea><br>
    <button type="submit">Simpan Perubahan</button>
</form>

<hr>
<nav>
    <a href="users_list.php">Daftar User</a> | 
    <a href="logout.php">Logout</a>
</nav>