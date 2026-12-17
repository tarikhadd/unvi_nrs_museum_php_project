<!DOCTYPE html>
<html lang="bs" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Muzej koda</title>
    <link href="<?= url('assets/vendor/bootstrap-v5.3/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= url('assets/img/favicon.jpg') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@700;800&display=swap" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <video class="bg-video" autoplay muted loop playsinline>
        <source src="<?= url('assets/bg-video/153271-804933473.mp4') ?>" type="video/mp4">
    </video>
    <div class="bg-overlay"></div>

    <?php require __DIR__ . '/navbar.php'; ?>

    <main class="container py-4 flex-grow-1">
        <?= $content ?>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body"><?= e($_SESSION['success']) ?></div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>



    <script src="<?= url('assets/vendor/bootstrap-v5.3/js/bootstrap.bundle.min.js') ?>"></script>
    <script>
        const toast = document.getElementById('successToast');
        if (toast) {
            new bootstrap.Toast(toast, {
                delay: 4000
            }).show();
        }
    </script>
</body>

</html>