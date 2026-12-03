<!DOCTYPE html>
<html lang="bs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Muzej koda</title>
    <link href="<?= url('assets/vendor/bootstrap-v5.3/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <?php require __DIR__ . '/navbar.php'; ?>

    <main class="container py-4 flex-grow-1">
        <?= $content ?>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>

    <script src="<?= url('assets/vendor/bootstrap-v5.3/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>