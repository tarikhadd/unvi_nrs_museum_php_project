<?php require __DIR__ . '/../../init.php'; ?>

<h1 class="mb-4">Rezervacije</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-body stat-card">
            <span class="text-secondary small">Aktivne rezervacije</span>
            <span class="stat-value">24</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body stat-card">
            <span class="text-secondary small">Danas</span>
            <span class="stat-value">5</span>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body stat-card">
            <span class="text-secondary small">Nove poruke</span>
            <span class="stat-value">3</span>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Gost</th>
                    <th>Termin</th>
                    <th>Ulaznice</th>
                    <th>Status</th>
                    <th>Podsjetnik</th>
                    <th class="text-end">Akcije</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="fw-semibold">Amar Hodžić</div>
                        <div class="text-secondary small">amar@example.com</div>
                    </td>
                    <td>12.12.2026 – 10:00<br><span class="text-secondary small">Obilazak</span></td>
                    <td>2</td>
                    <td><span class="badge">Aktivna</span></td>
                    <td class="text-secondary small">Nije poslan</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-secondary">Pošalji podsjetnik</button>
                        <button class="btn btn-sm btn-outline-danger">Otkaži</button>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="fw-semibold">Lejla Begić</div>
                        <div class="text-secondary small">lejla@example.com</div>
                    </td>
                    <td>12.12.2026 – 14:00<br><span class="text-secondary small">Radionica: Uvod u PHP</span></td>
                    <td>1</td>
                    <td><span class="badge">Aktivna</span></td>
                    <td class="text-secondary small">10.12.2026 09:00</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-secondary" disabled>Poslano</button>
                        <button class="btn btn-sm btn-outline-danger">Otkaži</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php layout_end('Rezervacije', 'layout-admin'); ?>