<?php require __DIR__ . '/../../init.php'; ?>

<h1 class="mb-4">Poruke</h1>

<div class="d-flex flex-column gap-3">
    <div class="card card-body">
        <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
            <div>
                <span class="fw-semibold">Amar Hodžić</span>
                <span class="text-secondary small ms-2">amar@example.com</span>
            </div>
            <span class="text-secondary small">03.12.2026 18:42</span>
        </div>
        <h2 class="h6 mb-1">Grupna posjeta</h2>
        <p class="mb-3 text-secondary">Da li postoji popust za grupu od 15 studenata?</p>
        <div class="d-flex gap-2">
            <a href="mailto:amar@example.com" class="btn btn-sm btn-outline-secondary">Odgovori</a>
            <button class="btn btn-sm btn-outline-danger">Obriši</button>
        </div>
    </div>

    <div class="card card-body">
        <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
            <div>
                <span class="fw-semibold">Lejla Begić</span>
                <span class="text-secondary small ms-2">lejla@example.com</span>
            </div>
            <span class="text-secondary small">02.12.2026 11:05</span>
        </div>
        <h2 class="h6 mb-1">Radionice</h2>
        <p class="mb-3 text-secondary">Kada je sljedeća PHP radionica?</p>
        <div class="d-flex gap-2">
            <a href="mailto:lejla@example.com" class="btn btn-sm btn-outline-secondary">Odgovori</a>
            <button class="btn btn-sm btn-outline-danger">Obriši</button>
        </div>
    </div>
</div>

<?php layout_end('Poruke', 'layout-admin'); ?>