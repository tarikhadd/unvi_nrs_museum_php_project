<?php require __DIR__ . '/../../init.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Programi</h1>
    <a href="<?= url('admin/program-form.php') ?>" class="btn btn-primary">+ Novi program</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Program</th>
                    <th>Datum i vrijeme</th>
                    <th>Popunjenost</th>
                    <th class="text-end">Akcije</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-semibold">Vođeni obilazak: Prvi računari</td>
                    <td>12.12.2026 – 10:00</td>
                    <td style="min-width: 160px">
                        <div class="small mb-1">12 / 20</div>
                        <div class="progress" style="height: 6px">
                            <div class="progress-bar" style="width: 60%"></div>
                        </div>
                    </td>
                    <td class="text-end">
                        <a href="<?= url('admin/program-form.php?id=1') ?>" class="btn btn-sm btn-outline-secondary">Izmijeni</a>
                        <button class="btn btn-sm btn-outline-danger">Obriši</button>
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold">Radionica: Uvod u PHP</td>
                    <td>12.12.2026 – 14:00</td>
                    <td>
                        <div class="small mb-1">12 / 12 <span class="badge text-bg-secondary ms-1">Popunjeno</span></div>
                        <div class="progress" style="height: 6px">
                            <div class="progress-bar bg-danger" style="width: 100%"></div>
                        </div>
                    </td>
                    <td class="text-end">
                        <a href="<?= url('admin/program-form.php?id=2') ?>" class="btn btn-sm btn-outline-secondary">Izmijeni</a>
                        <button class="btn btn-sm btn-outline-danger">Obriši</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php layout_end('Programi', 'layout-admin'); ?>