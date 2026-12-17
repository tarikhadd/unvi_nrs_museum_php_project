<?php
require __DIR__ . '/../../init.php';

use App\Models\Reservation;

// otkazivanje ili brisanje
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $reservation = Reservation::readById((int) $_POST['id']);

    if ($reservation && $_POST['action'] === 'cancel') {
        $reservation->cancel();
        $_SESSION['success'] = 'Rezervacija je otkazana.';
    }

    if ($reservation && $_POST['action'] === 'delete') {
        $reservation->delete();
        $_SESSION['success'] = 'Rezervacija je obrisana.';
    }

    header('Location: ' . url('admin/'));
    exit;
}

$reservations = Reservation::read();
?>

<h1 class="mb-4">Rezervacije</h1>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Gost</th>
                    <th>Program</th>
                    <th>Ulaznice</th>
                    <th>Status</th>
                    <th class="text-end">Akcije</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$reservations): ?>
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">Još nema rezervacija.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= e($r->name) ?></div>
                            <div class="text-secondary small"><?= e($r->email) ?></div>
                        </td>
                        <td>
                            <?= $r->programTitle ?><br>
                            <span class="text-secondary small"><?= $r->programStartsAt->format('d.m.Y – H:i') ?></span>
                        </td>
                        <td><?= $r->tickets ?></td>
                        <td>
                            <?php if ($r->status === 'active'): ?>
                                <span class="badge text-bg-success">Aktivna</span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">Otkazana</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <form method="post" class="d-inline">
                                <input type="hidden" name="id" value="<?= $r->id ?>">

                                <?php if ($r->status === 'active'): ?>
                                    <button type="submit" name="action" value="cancel" class="btn btn-sm btn-outline-secondary"
                                        onclick="return confirm('Otkazati rezervaciju?');">Otkaži</button>
                                <?php endif; ?>

                                <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Trajno obrisati rezervaciju?');">Obriši</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php layout_end('Rezervacije', 'layout-admin'); ?>