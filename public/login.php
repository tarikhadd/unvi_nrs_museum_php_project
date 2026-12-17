<?php
require __DIR__ . '/../init.php';

use App\Core\Auth;

$errors = [];
$email = $_POST['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = Auth::attemptToLogin($email, $_POST['password'] ?? '');

    if (!$errors) {
        header('Location: ' . url(Auth::isAdmin() ? 'admin/' : ''));
        exit;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <h1 class="h3 mb-4 text-center">Prijava</h1>

        <div class="alert alert-info small">
            <strong>Demo pristup (admin):</strong><br>
            Email: <code>admin@admin.com</code><br>
            Lozinka: <code>12345678</code>
        </div>

        <form method="post" class="card card-body shadow-sm">
            <?php require __DIR__ . '/../templates/errors.php'; ?>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Lozinka</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Prijavi se</button>
        </form>

        <p class="text-center mt-3">
            Nemaš nalog? <a href="<?= url('register.php') ?>">Registruj se</a>
        </p>
    </div>
</div>

<?php layout_end('Prijava'); ?>