<?php require __DIR__ . '/../init.php'; ?>

<h1 class="mb-4">Cijene i radno vrijeme</h1>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3">Ulaznice</h2>
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th>Vrsta</th><th class="text-end">Cijena</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Odrasli</td><td class="text-end">10 KM</td></tr>
                        <tr><td>Studenti i penzioneri</td><td class="text-end">6 KM</td></tr>
                        <tr><td>Djeca do 12 godina</td><td class="text-end">4 KM</td></tr>
                        <tr><td>Grupe (10+ osoba)</td><td class="text-end">7 KM po osobi</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="h5 mb-3">Radno vrijeme</h2>
                <ul class="list-unstyled mb-4">
                    <li>Utorak – Petak: 10:00 – 18:00</li>
                    <li>Subota – Nedjelja: 10:00 – 20:00</li>
                    <li>Ponedjeljak: zatvoreno</li>
                </ul>
                <a href="<?= url('reservation.php') ?>" class="btn btn-primary w-100">Rezerviši posjetu</a>
            </div>
        </div>
    </div>
</div>

<?php layout_end('Cijene'); ?>