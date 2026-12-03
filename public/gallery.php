<?php
require __DIR__ . '/../init.php';

$items = [
    ['ENIAC', 'Jedan od prvih elektronskih računara opće namjene (1945).', 'Računari'],
    ['Commodore 64', 'Najprodavaniji kućni računar svih vremena.', 'Računari'],
    ['ZX Spectrum', 'Britanski kućni računar koji je odgojio generaciju programera.', 'Računari'],
    ['Bušene kartice', 'Način na koji su se programi unosili prije tastatura.', 'Historija'],
    ['Fortran', 'Prvi široko korišteni programski jezik visokog nivoa (1957).', 'Jezici'],
    ['Prvi web server', 'Kako je nastao World Wide Web.', 'Web'],
];
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
    <div>
        <h1 class="mb-1">Galerija</h1>
        <p class="text-secondary mb-0">Predmeti iz historije računara i programiranja.</p>
    </div>
</div>

<div class="row g-4">
    <?php foreach ($items as [$name, $description, $category]): ?>
        <div class="col-sm-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="ratio ratio-4x3 bg-body-secondary d-flex align-items-center justify-content-center">
                    <span class="d-flex align-items-center justify-content-center text-secondary">Slika</span>
                </div>
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-2"><?= e($category) ?></span>
                    <h5 class="card-title"><?= e($name) ?></h5>
                    <p class="card-text"><?= e($description) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php layout_end('Galerija'); ?>