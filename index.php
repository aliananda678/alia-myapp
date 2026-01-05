<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Message Form</title>
</head>
<body>

<h1>Message Form</h1>

<?php
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = trim($_POST['nama']);
    $message = trim($_POST['pesan']);
    $email   = trim($_POST['email']);
    $nohp    = trim($_POST['nohp']);

    if ($name === '') {
        echo "<p style='color:red'>❌ Nama tidak boleh kosong</p>";
    } elseif ($message === '') {
        echo "<p style='color:red'>❌ Pesan tidak boleh kosong</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color:red'>❌ Email tidak valid</p>";
    } elseif ($nohp === '' || !is_numeric($nohp)) {
        echo "<p style='color:red'>❌ Nomor HP harus angka</p>";
    } else {
        $success = true;
        echo "<h2>Terima kasih, " . htmlspecialchars($name) . "</h2>";
        echo "<p><b>Pesan:</b> " . htmlspecialchars($message) . "</p>";
        echo "<p><b>Email:</b> " . htmlspecialchars($email) . "</p>";
        echo "<p><b>No HP:</b> " . htmlspecialchars($nohp) . "</p>";
    }
}
?>

<?php if (!$success): ?>
<form method="POST">
    <label>Nama :</label>
    <input type="text" name="nama"
    value="<?= $_POST['nama'] ?? '' ?>" required><br><br>

    <label>Pesan :</label>
    <textarea name="pesan" required><?= $_POST['pesan'] ?? '' ?></textarea><br><br>

    <label>Email :</label>
    <input type="email" name="email"
    value="<?= $_POST['email'] ?? '' ?>" required><br><br>

    <label>No HP :</label>
    <input type="text" name="nohp"
    value="<?= $_POST['nohp'] ?? '' ?>" required><br><br>

    <button type="submit">Submit</button>
</form>
<?php endif; ?>

</body>
</html>