<?php
require __DIR__ . '/../init.php';

use App\Models\Program;

// samo budući programi
$programs = array_filter(
    Program::read(),
    fn($program) => $program->startsAt >= new DateTime()
);
?>

<h1 class="mb-1">Programi</h1>
<p class="text-light mb-4">Obilasci, radionice i događaji. Rezervišite mjesto na vrijeme.</p>

<?php if (!$programs): ?>
    <p class="text-light">Trenutno nema najavljenih programa.</p>
<?php endif; ?>

<div class="row g-4">
    <?php foreach ($programs as $program): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <div class="text-primary small fw-semibold mb-2">
                        <?= $program->startsAt->format('d.m.Y') ?> · <?= $program->startsAt->format('H:i') ?>
                    </div>
                    <h5 class="card-title"><?= e($program->title) ?></h5>
                    <p class="card-text text-secondary"><?= e($program->description) ?></p>

                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <?php $free = $program->freeSeats(); ?>

                        <?php if ($free > 0): ?>
                            <span class="badge text-bg-success">Slobodno: <?= $free ?></span>
                            <a href="<?= url('reservation.php?program=' . $program->id) ?>"
                                class="btn btn-primary btn-sm">Rezerviši mjesto</a>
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