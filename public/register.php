<?php
require __DIR__ . '/../init.php';

use App\Core\Auth;

$errors = [];
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = Auth::register($name, $email, $_POST['password'] ?? '', $_POST['password_confirm'] ?? '');

    if (!$errors) {
        header('Location: ' . url(''));
        exit;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <h1 class="h3 mb-4 text-center">Registracija</h1>

        <form method="post" class="card card-body shadow-sm">
            <?php require __DIR__ . '/../templates/errors.php'; ?>

            <div class="mb-3">
                <label for="name" class="form-label">Ime i prezime</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= e($name) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Lozinka</label>
                <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                <div class="form-text">Najmanje 8 znakova.</div>
            </div>
            <div class="mb-3">
                <label for="password_confirm" class="form-label">Ponovi lozinku</label>
                <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Registruj se</button>
            <div class="form-text text-center mt-2">
                Nakon registracije bit ćete prijavljeni, ali nalog nema dodatnih funkcija dok ga administrator ne
                odobri.
            </div>
        </form>

        <p class="text-center mt-3">
            Već imaš nalog? <a href="<?= url('login.php') ?>">Prijavi se</a>
        </p>
    </div>
</div>

<?php layout_end('Registracija'); ?>