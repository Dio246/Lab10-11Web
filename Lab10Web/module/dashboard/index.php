<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
<p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
<p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>
<a href="/Lab10Web/auth/logout">Logout</a>