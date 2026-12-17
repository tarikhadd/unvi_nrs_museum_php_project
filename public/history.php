<?php
require __DIR__ . '/../init.php';

$events = [
    ['1843', 'Prvi program', 'Ada Lovelace objavljuje bilješke o Babbageovoj Analitičkoj mašini, uključujući algoritam koji se smatra prvim računarskim programom.'],
    ['1890', 'Bušene kartice', 'Herman Hollerith koristi bušene kartice za američki popis stanovništva. Ista ideja će decenijama služiti za unos programa.'],
    ['1936', 'Turingova mašina', 'Alan Turing opisuje teorijski model računara koji postaje temelj računarske nauke.'],
    ['1945', 'ENIAC', 'Završen jedan od prvih elektronskih računara opće namjene. Programirao se ručnim prespajanjem kablova.'],
    ['1957', 'Fortran', 'IBM-ov tim predvođen Johnom Backusom predstavlja Fortran, prvi široko korišteni programski jezik visokog nivoa.'],
    ['1969', 'ARPANET', 'Povezani su prvi računari mreže iz koje će kasnije nastati internet.'],
    ['1972', 'Programski jezik C', 'Dennis Ritchie u Bell Labsu razvija C, na kojem je napisan Unix i koji utiče na većinu kasnijih jezika.'],
    ['1982', 'Commodore 64', 'Na tržište dolazi kućni računar koji će postati jedan od najprodavanijih svih vremena.'],
    ['1991', 'World Wide Web', 'Tim Berners-Lee objavljuje prvu web stranicu. Web postaje dostupan svima.'],
    ['1995', 'PHP i JavaScript', 'Rasmus Lerdorf objavljuje prvu verziju PHP-a, a Brendan Eich stvara JavaScript. Web postaje dinamičan.'],
    ['2008', 'GitHub', 'Pokrenuta je platforma koja postaje centralno mjesto za dijeljenje koda i saradnju programera.'],
];
?>

<h1 class="mb-1">Historija koda</h1>
<p class="text-secondary mb-5">Kratki pregled trenutaka koji su oblikovali računare i programiranje.</p>

<div class="row g-4">
    <?php foreach ($events as [$year, $title, $text]): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="text-primary fw-bold fs-4 mb-1"><?= $year ?></div>
                    <h5 class="card-title"><?= $title ?></h5>
                    <p class="card-text text-secondary mb-0"><?= $text ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php layout_end('Historija koda'); ?>