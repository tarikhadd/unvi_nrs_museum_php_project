<?php
require __DIR__ . '/../init.php';

// privremeni podaci, kasnije iz tabele programs
$programs = [
    ['id' => 1, 'title' => 'Vođeni obilazak: Prvi računari', 'description' => 'Od ENIAC-a do Commodore 64. Obilazak s vodičem kroz stalnu postavku.', 'starts_at' => '2026-12-12 10:00', 'capacity' => 20, 'booked' => 12],
    ['id' => 2, 'title' => 'Radionica: Uvod u PHP', 'description' => 'Napravi svoju prvu dinamičku web stranicu. Laptop nije potreban.', 'starts_at' => '2026-12-12 14:00', 'capacity' => 12, 'booked' => 12],
    ['id' => 3, 'title' => 'Retro gaming večer', 'description' => 'Igraj klasike na originalnim konzolama iz 80-ih i 90-ih.', 'starts_at' => '2026-12-18 18:00', 'capacity' => 30, 'booked' => 7],
];
?>

<h1 class="mb-1">Programi</h1>
<p class="text-secondary mb-4">Obilasci, radionice i događaji. Rezervišite mjesto na vrijeme.</p>

<div class="row g-4">
    <?php foreach ($programs as $program): ?>
        <?php
        $free = $program['capacity'] - $program['booked'];
        $date = new DateTime($program['starts_at']);
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <div class="text-primary small fw-semibold mb-2">
                        <?= $date->format('d.m.Y') ?> · <?= $date->format('H:i') ?>
                    </div>
                    <h5 class="card-title"><?= e($program['title']) ?></h5>
                    <p class="card-text text-secondary"><?= e($program['description']) ?></p>

                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <?php if ($free > 0): ?>
                            <span class="badge text-bg-success">Slobodno: <?= $free ?></span>
                            <a href="<?= url('reservation.php?program=' . $program['id']) ?>" class="btn btn-primary btn-sm">Rezerviši mjesto</a>
                        <?php else: ?>
                            <span class="badge text-bg-secondary">Popunjeno</span>
                            <button class="btn btn-outline-secondary btn-sm" disabled>Rezerviši mjesto</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php layout_end('Programi'); ?>