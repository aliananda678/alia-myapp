<?php 
if ($_SERVER ['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars(trim($_POST['nama']));
    $message = htmlspecialchars(trim($_POST['pesan']));
    $email = htmlspecialchars(trim($_POST['email']));
    $nohp = htmlspecialchars(trim($_POST['nohp']));

    if ($name === '') {
        echo "❌ Nama tidak boleh kosong";
        exit;
    }

    if ($message === '') {
        echo "❌ Pesan tidak boleh kosong";
        exit;
    }

    if (!Filter_Var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Email tidak valid";
        exit;
    }

    if ($nohp === '' || ! is_numeric($nohp)) {
        echo "❌ Nomor HP harus diisi dan berupa angka";
        exit;
    }

    $name  = htmlspecialchars($name);
    $message = htmlspecialchars($message);
    $email = htmlspecialchars($email);
    $nohp  = htmlspecialchars($nohp);
    
    echo "<h2>Terima Kasih $name</h2>";
    echo "<p>Pesan Kamu: $message</p>";
    echo "<p>Email: $email</p>";
    echo "<p>No HP: $nohp</p>";

}else {
    echo "Metode Request Tidak Valid";
}
?>