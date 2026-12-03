<?php
require __DIR__ . '/../../init.php';

$isEdit = isset($_GET['id']);
?>

<a href="<?= url('admin/programs.php') ?>" class="text-secondary small">← Nazad na programe</a>
<h1 class="mt-2 mb-4"><?= $isEdit ? 'Izmijeni program' : 'Novi program' ?></h1>

<form method="post" class="card card-body" style="max-width: 720px">
    <div class="mb-3">
        <label for="title" class="form-label">Naziv programa</label>
        <input type="text" class="form-control" id="title" name="title" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Opis</label>
        <textarea class="form-control" id="description" name="description" rows="4"></textarea>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <label for="starts_at" class="form-label">Datum i vrijeme</label>
            <input type="datetime-local" class="form-control" id="starts_at" name="starts_at" required>
        </div>
        <div class="col-md-4">
            <label for="capacity" class="form-label">Broj mjesta</label>
            <input type="number" class="form-control" id="capacity" name="capacity" min="1" required>
        </div>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Sačuvaj izmjene' : 'Dodaj program' ?></button>
        <a href="<?= url('admin/programs.php') ?>" class="btn btn-outline-secondary">Odustani</a>
    </div>
</form>

<?php layout_end($isEdit ? 'Izmijeni program' : 'Novi program', 'layout-admin'); ?>