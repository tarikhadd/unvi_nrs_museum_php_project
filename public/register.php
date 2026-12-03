<?php require __DIR__ . '/../init.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <h1 class="h3 mb-4 text-center">Registracija</h1>

        <form method="post" class="card card-body shadow-sm">
            <div class="mb-3">
                <label for="name" class="form-label">Ime i prezime</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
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
        </form>

        <p class="text-center mt-3">
            Već imaš nalog? <a href="<?= url('login.php') ?>">Prijavi se</a>
        </p>
    </div>
</div>

<?php layout_end('Registracija'); ?>