<?php require __DIR__ . '/../init.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="mb-1">Rezervacija posjete</h1>
        <p class="text-secondary mb-4">Odaberite termin. Potvrdu ćete dobiti na email.</p>

        <form method="post" class="card card-body shadow-sm">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Ime i prezime</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="col-md-8">
                    <label for="slot_id" class="form-label">Termin</label>
                    <select class="form-select" id="slot_id" name="slot_id" required>
                        <option value="">Odaberi termin...</option>
                        <option value="1">12.12.2026 – 10:00 (Obilazak)</option>
                        <option value="2">12.12.2026 – 14:00 (Radionica: Uvod u PHP)</option>
                        <option value="3">13.12.2026 – 11:00 (Obilazak)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="tickets" class="form-label">Broj ulaznica</label>
                    <input type="number" class="form-control" id="tickets" name="tickets" min="1" max="10" value="1" required>
                </div>
                <div class="col-12">
                    <label for="note" class="form-label">Napomena (opcionalno)</label>
                    <textarea class="form-control" id="note" name="note" rows="3"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-4">Potvrdi rezervaciju</button>
        </form>
    </div>
</div>

<?php layout_end('Rezervacija'); ?>