<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($title ?? 'Bridge') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/Bridge/public/assets/css/style.css">
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand fw-bold" href="/Bridge/public/">Bridge</a>
<div class="ms-auto d-flex gap-2">
<?php if (isset($_SESSION['user'])): ?>
<span class="navbar-text text-white"><?= htmlspecialchars($_SESSION['user']['prenom']) ?></span>
<a class="btn btn-outline-light btn-sm" href="/Bridge/public/index.php?controller=auth&action=logout">Déconnexion</a>
<?php else: ?>
<a class="btn btn-outline-light btn-sm" href="/Bridge/public/index.php?controller=auth&action=login">Connexion</a>
<?php endif; ?>
</div>
</div>
</nav>
<main class="container py-5">
<?php if (!empty($_SESSION['success'])): ?>
<div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
<?php unset($_SESSION['success']); endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($_SESSION['error']) ?>
    </div>

    <?php unset($_SESSION['error']); ?>
<?php endif; ?>