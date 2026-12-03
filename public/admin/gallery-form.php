<?php
require __DIR__ . '/../../init.php';

$isEdit = isset($_GET['id']);
?>

<a href="<?= url('admin/gallery.php') ?>" class="text-secondary small">← Nazad na galeriju</a>
<h1 class="mt-2 mb-4"><?= $isEdit ? 'Izmijeni predmet' : 'Novi predmet' ?></h1>

<form method="post" enctype="multipart/form-data" class="card card-body" style="max-width: 720px">
    <div class="mb-3">
        <label for="name" class="form-label">Naziv</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>
    <div class="mb-3">
        <label for="category" class="form-label">Kategorija</label>
        <select class="form-select" id="category" name="category" required>
            <option value="">Odaberi...</option>
            <option>Računari</option>
            <option>Jezici</option>
            <option>Historija</option>
            <option>Web</option>
            <option>Igre</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Opis</label>
        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
    </div>
    <div class="mb-4">
        <label for="image" class="form-label">Slika</label>
        <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp" <?= $isEdit ? '' : 'required' ?>>
        <div class="form-text">JPG, PNG ili WEBP, najviše 2 MB.<?= $isEdit ? ' Ostavi prazno da zadržiš postojeću.' : '' ?></div>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Sačuvaj izmjene' : 'Dodaj predmet' ?></button>
        <a href="<?= url('admin/gallery.php') ?>" class="btn btn-outline-secondary">Odustani</a>
    </div>
</form>

<?php layout_end($isEdit ? 'Izmijeni predmet' : 'Novi predmet', 'layout-admin'); ?>