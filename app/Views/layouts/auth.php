<?php $css = 'admin.css'; $robots = 'noindex, nofollow'; ?>
<!doctype html>
<html lang="en">
<head>
    <?php require __DIR__ . '/head.php'; ?>
</head>
<body class="auth">
    <main class="auth__card">
        <img class="auth__logo" src="<?= e(asset('img/logo.webp')) ?>" alt="LIVAH" width="110" height="110">
        <?php component('flash'); ?>
        <?= $content ?>
    </main>
</body>
</html>
