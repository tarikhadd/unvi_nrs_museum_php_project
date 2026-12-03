<?php $current = basename($_SERVER['SCRIPT_NAME']); ?>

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
                <li class="nav-item">
                    <a class="nav-link" href="<?= url('login.php') ?>">Prijava</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary" href="<?= url('reservation.php') ?>">Rezerviši</a>
                </li>
            </ul>
        </div>
    </div>
</nav>