<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.<br>";

    // Uji insert jika belum ada data
    if (count($db->getAllUsers()) === 0) {
        $db->insertUser("Dio Surya Pratama", "dio@pelitabangsa.ac.id");
        echo "Data contoh berhasil ditambahkan.<br>";
    }

    $users = $db->getAllUsers();
    echo "<pre>";
    print_r($users);
    echo "</pre>";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage();
}
?>