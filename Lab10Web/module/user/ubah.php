<?php
$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$user = $db->getUserById($id);

if (!$user) {
    echo "<p>Data pengguna tidak ditemukan.</p>";
    return;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan format email harus valid.";
    } else {
        try {
            if ($db->updateUser($id, $nama, $email)) {
                header("Location: /lab10_php_oop/user/index");
                exit;
            }
            $pesan = "Gagal memperbarui data.";
        } catch (Throwable $e) {
            $pesan = "Error: Email sudah terdaftar pada pengguna lain.";
        }
    }
}

$form = new Form("", "Update Data");
$form->addField("nama", "Nama Lengkap", "text", [], true, $user["nama"]);
$form->addField("email", "Email", "text", [], true, $user["email"]);
?>
<h2>Ubah Pengguna</h2>
<?php if ($pesan !== ""): ?>
    <p style="color:red;"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>