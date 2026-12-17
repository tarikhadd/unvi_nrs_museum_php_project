<?php
require __DIR__ . '/../../init.php';

use App\Models\Message;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $message = Message::readById((int) $_POST['id']);

    if ($message && $_POST['action'] === 'read') {
        $message->markAsRead();
    }

    if ($message && $_POST['action'] === 'delete') {
        $message->delete();
        $_SESSION['success'] = 'Poruka je obrisana.';
    }

    header('Location: ' . url('admin/messages.php'));
    exit;
}

$messages = Message::read();
?>

<h1 class="mb-4">Poruke</h1>

<?php if (!$messages): ?>
    <p class="text-secondary">Još nema poruka.</p>
<?php endif; ?>

<div class="d-flex flex-column gap-3">
    <?php foreach ($messages as $message): ?>
        <div class="card card-body <?= $message->isRead ? '' : 'border-primary' ?>">
            <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
                <div>
                    <span class="fw-semibold"><?= e($message->name) ?></span>
                    <span class="text-secondary small ms-2"><?= e($message->email) ?></span>
                    <?php if (!$message->isRead): ?>
                        <span class="badge text-bg-primary ms-2">Nova</span>
                    <?php endif; ?>
                </div>
                <span class="text-secondary small"><?= $message->createdAt->format('d.m.Y H:i') ?></span>
            </div>

            <?php if ($message->subject !== ''): ?>
                <h2 class="h6 mb-1"><?= e($message->subject) ?></h2>
            <?php endif; ?>
            <p class="mb-3 text-secondary"><?= nl2br(e($message->body)) ?></p>

            <form method="post" class="d-flex gap-2">
                <input type="hidden" name="id" value="<?= $message->id ?>">
                <a href="mailto:<?= e($message->email) ?>" class="btn btn-sm btn-outline-secondary">Odgovori</a>

                <?php if (!$message->isRead): ?>
                    <button type="submit" name="action" value="read" class="btn btn-sm btn-outline-primary">
                        Označi kao pročitano
                    </button>
                <?php endif; ?>

                <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger"
                    onclick="return confirm('Obrisati poruku?');">Obriši</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>

<?php layout_end('Poruke', 'layout-admin'); ?>