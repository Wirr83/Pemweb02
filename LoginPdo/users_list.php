<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT name, email, biografi FROM users");
$users = $stmt->fetchAll();
?>

<h2>Daftar Pengguna Sistem</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Biografi</th>
    </tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['biografi']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<br>
<a href="profile.php">Kembali ke Profil</a>