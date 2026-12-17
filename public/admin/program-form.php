<?php
require __DIR__ . '/../../init.php';

use App\Models\Program;

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$program = $id ? Program::readById($id) : null;
$isEdit = $program !== null;

// poslan ID koji ne postoji
if ($id && !$program) {
    header('Location: ' . url('admin/programs.php'));
    exit;
}

// početne vrijednosti polja: iz baze kod izmjene, prazne kod dodavanja
$errors = [];
$title = $program?->title ?? '';
$description = $program?->description ?? '';
$startsAt = $program?->startsAt->format('Y-m-d\TH:i') ?? '';
$capacity = $program?->capacity ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $startsAt = $_POST['starts_at'] ?? '';
    $capacity = $_POST['capacity'] ?? '';

    if ($title === '') {
        $errors['title'] = 'Naziv je obavezan.';
    }
    if (!strtotime($startsAt)) {
        $errors['starts_at'] = 'Datum i vrijeme nisu ispravni.';
    }
    if ((int) $capacity < 1) {
        $errors['capacity'] = 'Broj mjesta mora biti veći od 0.';
    }

    if (!$errors) {
        $dbDate = date('Y-m-d H:i:s', strtotime($startsAt));

        if ($isEdit) {
            $program->update($title, $description, $dbDate, (int) $capacity);
            $_SESSION['success'] = 'Program je izmijenjen.';
        } else {
            Program::create($title, $description, $dbDate, (int) $capacity);
            $_SESSION['success'] = 'Program je dodan.';
        }

        header('Location: ' . url('admin/programs.php'));
        exit;
    }
}
?>

<a href="<?= url('admin/programs.php') ?>" class="text-secondary small">← Nazad na programe</a>
<h1 class="mt-2 mb-4"><?= $isEdit ? 'Izmijeni program' : 'Novi program' ?></h1>

<form method="post" class="card card-body" style="max-width: 720px">
    <div class="mb-3">
        <label for="title" class="form-label">Naziv programa</label>
        <input type="text" id="title" name="title" value="<?= e($title) ?>" required
            class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>">
        <div class="invalid-feedback"><?= $errors['title'] ?? '' ?></div>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Opis</label>
        <textarea class="form-control" id="description" name="description" rows="4"><?= e($description) ?></textarea>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-8">
            <label for="starts_at" class="form-label">Datum i vrijeme</label>
            <input type="datetime-local" id="starts_at" name="starts_at" value="<?= $startsAt ?>" required
                class="form-control <?= isset($errors['starts_at']) ? 'is-invalid' : '' ?>">
            <div class="invalid-feedback"><?= $errors['starts_at'] ?? '' ?></div>
        </div>
        <div class="col-md-4">
            <label for="capacity" class="form-label">Broj mjesta</label>
            <input type="number" id="capacity" name="capacity" min="1" value="<?= $capacity ?>" required
                class="form-control <?= isset($errors['capacity']) ? 'is-invalid' : '' ?>">
            <div class="invalid-feedback"><?= $errors['capacity'] ?? '' ?></div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Sačuvaj izmjene' : 'Dodaj program' ?></button>
        <a href="<?= url('admin/programs.php') ?>" class="btn btn-outline-secondary">Odustani</a>
    </div>
</form>

<?php layout_end($isEdit ? 'Izmijeni program' : 'Novi program', 'layout-admin'); ?>