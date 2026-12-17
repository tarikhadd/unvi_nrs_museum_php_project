<?php
require __DIR__ . '/../init.php';

use App\Models\Message;

$errors = [];
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$subject = $_POST['subject'] ?? '';
$body = $_POST['message'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($name);
    $subject = trim($subject);
    $body = trim($body);

    if ($name === '') {
        $errors['name'] = 'Ime je obavezno.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email nije ispravan.';
    }
    if ($body === '') {
        $errors['message'] = 'Poruka je obavezna.';
    }

    if (!$errors) {
        Message::create($name, $email, $subject, $body);

        $_SESSION['success'] = 'Poruka je poslana. Javit ćemo vam se uskoro.';
        header('Location: ' . url('contact.php'));
        exit;
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="mb-1">Kontakt</h1>
        <p class="text-light mb-4">Imate pitanje? Pošaljite nam poruku.</p>

        <form method="post" class="card card-body shadow-sm">
            <div class="mb-3">
                <label for="name" class="form-label">Ime i prezime</label>
                <input type="text" id="name" name="name" value="<?= e($name) ?>" required
                    class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>">
                <div class="invalid-feedback"><?= $errors['name'] ?? '' ?></div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required
                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>">
                <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
            </div>
            <div class="mb-3">
                <label for="subject" class="form-label">Naslov</label>
                <input type="text" id="subject" name="subject" value="<?= e($subject) ?>" class="form-control">
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Poruka</label>
                <textarea id="message" name="message" rows="5" required
                    class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>"><?= e($body) ?></textarea>
                <div class="invalid-feedback"><?= $errors['message'] ?? '' ?></div>
            </div>
            <button type="submit" class="btn btn-primary">Pošalji</button>
        </form>
    </div>
</div>

<?php layout_end('Kontakt'); ?>