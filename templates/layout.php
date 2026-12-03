<!DOCTYPE html>
<html lang="bs">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Muzej koda') ?></title>
    <link href="assets/vendor/bootstrap-v5.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>


    <main class="container py-4">
        <?= $content ?>
    </main>

    <script src="assets/vendor/bootstrap-v5.3/js/bootstrap.bundle.min.js"></script>
</body>

</html>