<?php
require __DIR__ . '/../../init.php';

use App\Models\Program;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $program = Program::readById((int) $_POST['id']);

    if ($program) {
        $program->delete();
        $_SESSION['success'] = 'Program je obrisan.';
    }

    header('Location: ' . url('admin/programs.php'));
    exit;
}

$programs = Program::read();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Programi</h1>
    <a href="<?= url('admin/program-form.php') ?>" class="btn btn-primary">+ Novi program</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Program</th>
                    <th>Datum i vrijeme</th>
                    <th>Broj mjesta</th>
                    <th class="text-end">Akcije</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$programs): ?>
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-4">Još nema programa.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($programs as $program): ?>
                    <tr>
                        <td class="fw-semibold"><?= $program->title ?></td>
                        <td><?= $program->startsAt->format('d.m.Y – H:i') ?></td>
                        <td><?= $program->capacity ?></td>
                        <td class="text-end">
                            <a href="<?= url('admin/program-form.php?id=' . $program->id) ?>"
                                class="btn btn-sm btn-outline-secondary">Izmijeni</a>

                            <form method="post" class="d-inline"
                                onsubmit="return confirm('Obrisati program i sve njegove rezervacije?');">
                                <input type="hidden" name="id" value="<?= $program->id ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">Obriši</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php layout_end('Programi', 'layout-admin'); ?>