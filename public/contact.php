<?php require __DIR__ . '/../init.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="mb-1">Kontakt</h1>
        <p class="text-secondary mb-4">Imate pitanje? Pošaljite nam poruku.</p>

        <form method="post" class="card card-body shadow-sm">
            <div class="mb-3">
                <label for="name" class="form-label">Ime i prezime</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="subject" class="form-label">Naslov</label>
                <input type="text" class="form-control" id="subject" name="subject">
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Poruka</label>
                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Pošalji</button>
        </form>
    </div>
</div>

<?php layout_end('Kontakt'); ?>