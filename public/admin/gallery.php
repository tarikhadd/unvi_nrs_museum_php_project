<?php require __DIR__ . '/../../init.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Galerija</h1>
    <a href="<?= url('admin/gallery-form.php') ?>" class="btn btn-primary">+ Dodaj predmet</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 80px">Slika</th>
                    <th>Naziv</th>
                    <th>Kategorija</th>
                    <th>Dodano</th>
                    <th class="text-end">Akcije</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><div class="ratio ratio-1x1 rounded bg-body-secondary" style="width: 56px"></div></td>
                    <td class="fw-semibold">Commodore 64</td>
                    <td><span class="badge">Računari</span></td>
                    <td class="text-secondary small">01.12.2026</td>
                    <td class="text-end">
                        <a href="<?= url('admin/gallery-form.php?id=1') ?>" class="btn btn-sm btn-outline-secondary">Izmijeni</a>
                        <button class="btn btn-sm btn-outline-danger">Obriši</button>
                    </td>
                </tr>
                <tr>
                    <td><div class="ratio ratio-1x1 rounded bg-body-secondary" style="width: 56px"></div></td>
                    <td class="fw-semibold">ENIAC</td>
                    <td><span class="badge">Računari</span></td>
                    <td class="text-secondary small">28.11.2026</td>
                    <td class="text-end">
                        <a href="<?= url('admin/gallery-form.php?id=2') ?>" class="btn btn-sm btn-outline-secondary">Izmijeni</a>
                        <button class="btn btn-sm btn-outline-danger">Obriši</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php layout_end('Galerija', 'layout-admin'); ?>