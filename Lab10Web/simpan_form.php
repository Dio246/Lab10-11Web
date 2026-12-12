<?php
function e($val) {
    return htmlspecialchars((string)$val, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $hobi = isset($_POST["hobi"]) && is_array($_POST["hobi"])
        ? implode(", ", array_map("e", $_POST["hobi"]))
        : "-";

    echo "<h3>Hasil Input Form</h3>";
    echo "Nama: " . e($_POST["nama"] ?? "") . "<br>";
    echo "Tanggal Lahir: " . e($_POST["tgl_lahir"] ?? "") . "<br>";
    echo "Email: " . e($_POST["email"] ?? "") . "<br>";
    echo "Jenis Kelamin: " . e($_POST["jenis_kelamin"] ?? "") . "<br>";
    echo "Agama: " . e($_POST["agama"] ?? "") . "<br>";
    echo "Hobi: " . $hobi . "<br>";
    echo "Alamat: " . nl2br(e($_POST["alamat"] ?? "")) . "<br><br>";
    echo '<a href="form_input.php">Kembali ke Form</a>';
}
?>