<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("simpan_form.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], true, "2007-04-17");
$form->addField("email", "Email", "text", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true, "L");
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu" => "Hindu",
    "Budha" => "Budha"
], true, "Islam");
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca",
    "Coding" => "Coding",
    "Audio System" => "Audio System"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, "Bekasi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa - Latihan 2</title>
</head>
<body>
    <h2>Form Input Mahasiswa</h2>
    <?php $form->displayForm(); ?>
</body>
</html>