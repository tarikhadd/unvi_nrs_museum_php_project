<?php require __DIR__ . '/../init.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Moje rezervacije</h1>
    <a href="<?= url('reservation.php') ?>" class="btn btn-primary">Nova rezervacija</a>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Termin</th>
                <th>Program</th>
                <th>Ulaznice</th>
                <th>Status</th>
                <th class="text-end">Akcije</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>12.12.2026 – 10:00</td>
                <td>Obilazak</td>
                <td>2</td>
                <td><span class="badge text-bg-success">Aktivna</span></td>
                <td class="text-end">
                    <a href="#" class="btn btn-sm btn-outline-secondary">Izmijeni</a>
                    <a href="#" class="btn btn-sm btn-outline-danger">Otkaži</a>
                </td>
            </tr>
            <tr>
                <td>02.11.2026 – 14:00</td>
                <td>Radionica: Uvod u PHP</td>
                <td>1</td>
                <td><span class="badge text-bg-secondary">Otkazana</span></td>
                <td class="text-end"></td>
            </tr>
        </tbody>
    </table>
</div>

<?php layout_end('Moje rezervacije'); ?>