<?php
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    // Tambahkan "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php", jika ada
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php"
];

$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    // Tambahkan "artikel/hapus" jika ada
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>

<?php
$db = new Database();
$users = $db->getAllUsers();
?>
<h2>Daftar Pengguna</h2>
<p><a href="/lab10_php_oop/user/tambah">+ Tambah Pengguna</a></p>

<table class="data">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($users)): ?>
            <tr><td colspan="4">Belum ada data pengguna.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($users as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?></td>
                <td>
                    <a href="/lab10_php_oop/user/ubah?id=<?= (int)$row["id"] ?>">Ubah</a> |
                    <a href="/lab10_php_oop/user/hapus?id=<?= (int)$row["id"] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>