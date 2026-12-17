<?php $current = basename($_SERVER['SCRIPT_NAME']); ?>
<!DOCTYPE html>
<html lang="bs">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Admin | Muzej koda</title>
    <link href="<?= url('assets/vendor/bootstrap-v5.3/css/bootstrap.min.css') ?>" rel="stylesheet">
</head>

<body>

    <div class="container-fluid">
        <div class="row min-vh-100">

            <aside class="col-md-3 col-lg-2 bg-dark text-white p-3">
                <a class="d-block fs-5 fw-bold text-white text-decoration-none mb-4"
                    href="<?= url('admin/') ?>">Admin</a>

                <ul class="nav nav-pills flex-column gap-1">
                    <li class="nav-item">
                        <a class="nav-link text-white <?= $current === 'index.php' ? 'active' : '' ?>"
                            href="<?= url('admin/') ?>">Rezervacije</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white <?= $current === 'messages.php' ? 'active' : '' ?>"
                            href="<?= url('admin/messages.php') ?>">Poruke</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white <?= in_array($current, ['programs.php', 'program-form.php']) ? 'active' : '' ?>"
                            href="<?= url('admin/programs.php') ?>">Programi</a>
                    </li>
                </ul>

                <hr class="border-secondary">

                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link text-white-50" href="<?= url() ?>">← Nazad na sajt</a></li>
                    <li class="nav-item"><a class="nav-link text-white-50" href="<?= url('logout.php') ?>">Odjava</a>
                    </li>
                </ul>
            </aside>

            <main class="col-md-9 col-lg-10 p-4 bg-body-tertiary">
                <?= $content ?>
            </main>

            <?php if (!empty($_SESSION['success'])): ?>
                <div class="toast-container position-fixed bottom-0 end-0 p-3">
                    <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert">
                        <div class="d-flex">
                            <div class="toast-body"><?= e($_SESSION['success']) ?></div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

        </div>
    </div>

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