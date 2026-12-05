<?php
use App\Core\Auth;

$current = basename($_SERVER['SCRIPT_NAME']);
?>

<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url() ?>">&lt;Muzej koda/&gt;</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Otvori meni">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'index.php' ? 'active' : '' ?>" href="<?= url() ?>">Početna</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'gallery.php' ? 'active' : '' ?>"
                        href="<?= url('gallery.php') ?>">Galerija</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'programs.php' ? 'active' : '' ?>"
                        href="<?= url('programs.php') ?>">Programi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'pricing.php' ? 'active' : '' ?>"
                        href="<?= url('pricing.php') ?>">Cijene</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'contact.php' ? 'active' : '' ?>"
                        href="<?= url('contact.php') ?>">Kontakt</a>
                </li>
            </ul>

            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                <?php if (Auth::isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('admin/') ?>">Admin panel</a>
                    </li>
                <?php elseif (Auth::isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current === 'my-reservations.php' ? 'active' : '' ?>"
                            href="<?= url('my-reservations.php') ?>">Moje rezervacije</a>
                    </li>
                <?php endif; ?>

                <?php if (Auth::isLoggedIn()): ?>
                    <li class="nav-item">
                        <span class="navbar-text small"><?= e($_SESSION['user_name']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('logout.php') ?>">Odjava</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current === 'login.php' ? 'active' : '' ?>"
                            href="<?= url('login.php') ?>">Prijava</a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="btn btn-primary" href="<?= url('reservation.php') ?>">Rezerviši</a>
                </li>
            </ul>
        </div>
    </div>
</nav>