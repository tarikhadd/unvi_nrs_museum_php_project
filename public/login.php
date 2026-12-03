<?php require __DIR__ . '/../init.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <h1 class="h3 mb-4 text-center">Prijava</h1>

        <form method="post" class="card card-body shadow-sm">
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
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