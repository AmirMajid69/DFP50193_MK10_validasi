<?php
session_start();
// process.php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menetapkan input kepada pemboleh ubah spesifik [cite: 13]
    $nama = $_POST['nama'];
    $alasan = $_POST['alasan'];
    
    $errors = [];

    // Paparkan mesej ralat jika input kosong [cite: 14]
    if (empty($nama)) {
        $errors[] = "Sila masukkan nama anda.";
    }

    // Mesej ralat jika alasan kurang daripada 25 aksara [cite: 14]
    if (strlen($alasan) < 25) {
        $errors[] = "Alasan permohonan mestilah sekurang-kurangnya 25 aksara.";
    }

    if (!empty($errors)) {
        echo "<div class='error-text'>";
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
        echo "</div>";
    } else {
        echo "<h2 style='color:green;'>Permohonan Berjaya Diterima!</h2>";
    }

    // Pautan navigasi kembali ke apply.php 
    echo "<br><a href='index.php' class='nav-link'>Kembali ke Borang Permohonan</a>";
}
?>