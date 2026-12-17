<?php
use App\Core\Auth;

$current = basename($_SERVER['SCRIPT_NAME']);
$userName = $_SESSION['user_name'] ?? '';
$initial = mb_strtoupper(mb_substr($userName, 0, 1));
?>

<nav class="navbar navbar-expand-lg bg-dark bg-opacity-75" data-bs-theme="dark">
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
                    <a class="nav-link <?= $current === 'programs.php' ? 'active' : '' ?>"
                        href="<?= url('programs.php') ?>">Programi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current === 'history.php' ? 'active' : '' ?>"
                        href="<?= url('history.php') ?>">Historija</a>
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

            <ul class="navbar-nav align-items-lg-center gap-lg-3">
                <li class="nav-item">
                    <a class="btn btn-primary" href="<?= url('reservation.php') ?>">Rezerviši</a>
                </li>

                <?php if (Auth::isLoggedIn()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <span
                                class="rounded-circle bg-primary text-white fw-semibold d-inline-flex align-items-center justify-content-center"
                                style="width: 34px; height: 34px;"><?= e($initial) ?></span>
                            <span><?= e($userName) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if (Auth::isAdmin()): ?>
                                <li><a class="dropdown-item" href="<?= url('admin/') ?>">Admin panel</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                            <?php endif; ?>
                            <li><a class="dropdown-item text-danger" href="<?= url('logout.php') ?>">Odjava</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current === 'login.php' ? 'active' : '' ?>"
                            href="<?= url('login.php') ?>">Prijava</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

</nav>


<?php if (Auth::isLoggedIn() && !Auth::isAdmin()): ?>
    <marquee class="container py-2 small text-warning">
        Nalog čeka odobrenje administratora. Do tada nema dodatnih funkcija.
    </marquee>
<?php endif; ?>