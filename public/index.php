<?php
require __DIR__ . '/../init.php';

?>

<section class="p-5 mb-4 bg-body-tertiary rounded-3">
    <div class="container-fluid py-4">
        <h1 class="display-5 fw-bold homepage-title">Muzej koda</h1>
        <p class="col-md-8 fs-5">
            Od bušenih kartica do modernih frameworka. Prošetajte kroz historiju
            računara i programiranja.
        </p>
        <div class="d-grid gap-2 d-md-flex">
            <a href="<?= url('reservation.php') ?>" class="btn btn-primary btn-lg">Rezerviši posjetu</a>
            <a href="<?= url('history.php') ?>" class="btn btn-outline-secondary btn-lg">
                Pogledaj historiju koda i programskih jezika
            </a>
        </div>
    </div>
</section>


<?php layout_end('Muzej koda'); ?>