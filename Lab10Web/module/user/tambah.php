<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan format email harus valid.";
    } else {
        try {
            $db = new Database();
            if ($db->insertUser($nama, $email)) {
                header("Location: /lab10_php_oop/user/index");
                exit;
            }
            $pesan = "Gagal menyimpan data.";
        } catch (Throwable $e) {
            $pesan = "Error: Email sudah digunakan atau terjadi kesalahan database.";
        }
    }
}

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);
?>
<h2>Tambah Pengguna</h2>
<?php if ($pesan !== ""): ?>
    <p style="color:red;"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>