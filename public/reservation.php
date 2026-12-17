<?php
require __DIR__ . '/../init.php';

use App\Models\Program;
use App\Models\Reservation;

// programi koji još nisu prošli
$programs = array_filter(
    Program::read(),
    fn($program) => $program->startsAt >= new DateTime()
);

$errors = [];
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$programId = (int) ($_POST['program_id'] ?? $_GET['program'] ?? 0);
$tickets = (int) ($_POST['tickets'] ?? 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($name);

    if ($name === '') {
        $errors['name'] = 'Ime je obavezno.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email nije ispravan.';
    }
    if ($tickets < 1 || $tickets > 10) {
        $errors['tickets'] = 'Broj ulaznica mora biti od 1 do 10.';
    }

    $program = Program::readById($programId);

    if (!$program) {
        $errors['program_id'] = 'Odaberi program.';
    } elseif ($tickets > $program->freeSeats()) {
        $errors['tickets'] = 'Nema dovoljno slobodnih mjesta (slobodno: ' . $program->freeSeats() . ').';
    }

    if (!$errors) {
        Reservation::create($programId, null, $name, $email, $tickets);

        $_SESSION['success'] = 'Rezervacija je uspješna. Vidimo se!';
        header('Location: ' . url('programs.php'));
        exit;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="mb-1">Rezervacija posjete</h1>
        <p class="text-secondary mb-4">Odaberite program i broj ulaznica.</p>

        <form method="post" class="card card-body shadow-sm">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Ime i prezime</label>
                    <input type="text" id="name" name="name" value="<?= e($name) ?>" required
                        class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= $errors['name'] ?? '' ?></div>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($email) ?>" required
                        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
                </div>
                <div class="col-md-8">
                    <label for="program_id" class="form-label">Program</label>
                    <select id="program_id" name="program_id" required
                        class="form-select <?= isset($errors['program_id']) ? 'is-invalid' : '' ?>">
                        <option value="">Odaberi program...</option>
                        <?php foreach ($programs as $program): ?>
                            <option value="<?= $program->id ?>" <?= $program->id === $programId ? 'selected' : '' ?>>
                                <?= e($program->title) ?> – <?= $program->startsAt->format('d.m.Y, H:i') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= $errors['program_id'] ?? '' ?></div>
                </div>
                <div class="col-md-4">
                    <label for="tickets" class="form-label">Broj ulaznica</label>
                    <input type="number" id="tickets" name="tickets" min="1" max="10" value="<?= $tickets ?>" required
                        class="form-control <?= isset($errors['tickets']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= $errors['tickets'] ?? '' ?></div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-4">Potvrdi rezervaciju</button>
        </form>
    </div>
</div>

<?php layout_end('Rezervacija'); ?>