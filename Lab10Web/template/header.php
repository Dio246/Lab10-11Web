<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP OOP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f6fa; }
        header { background: #2c3e50; color: #fff; padding: 14px 24px; }
        .layout { display: flex; min-height: calc(100vh - 110px); }
        nav { width: 210px; background: #34495e; padding: 16px; display: flex; flex-direction: column; gap: 10px; }
        nav a { color: #ecf0f1; text-decoration: none; padding: 8px 10px; border-radius: 4px; }
        nav a:hover { background: #1abc9c; }
        main { flex: 1; padding: 24px; background: #fff; }
        table.data { border-collapse: collapse; width: 100%; margin-top: 12px; }
        table.data th, table.data td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; }
        table.data th { background: #f0f2f5; }
        footer { background: #2c3e50; color: #fff; text-align: center; padding: 10px; }
    </style>
</head>
<body>
<header><h1>Aplikasi Modular PHP OOP</h1></header>
<div class="layout">
    <?php include __DIR__ . "/sidebar.php"; ?>
    <main>