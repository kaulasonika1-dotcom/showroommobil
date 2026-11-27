<?php if (!isset($PAGE_TITLE)) { $PAGE_TITLE = 'Showroom Mobilku'; } ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($PAGE_TITLE) ?> — Showroom Mobilku</title>
<link rel="stylesheet" href="<?= $BASE ?>assets/css/style.css">
</head>
<body>
<div class="app">
<?php require __DIR__ . '/sidebar.php'; ?>
<main class="main">
