<?php
$naslovStrani = 'Opravila - Seminarska naloga';
require_once 'header.php';
?>

<main class="container my-4">
    <section class="content-section todo-wrapper">
        <h1 class="h3 mb-3">Moja opravila</h1>
        <div class="row g-2">
            <div class="col-md-9">
                <label for="novoOpravilo" class="form-label">Novo opravilo</label>
                <input type="text" id="novoOpravilo" class="form-control" placeholder="Vpiši novo opravilo">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button id="dodajNalogo" class="btn btn-primary w-100" type="button">Dodaj nalogo</button>
            </div>
        </div>

        <ul id="seznamOpravil" class="list-group mt-4"></ul>

        <div class="todo-stats mt-4">
            <span>Odprta opravila: <strong id="stevecOdprtih">0</strong></span>
            <span>Dokončana opravila: <strong id="stevecDokoncanih">0</strong></span>
        </div>
    </section>
</main>

<?php require_once 'footer.php'; ?>
