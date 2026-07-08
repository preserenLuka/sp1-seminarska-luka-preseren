<?php
$naslovStrani = 'Domov - Seminarska naloga';
require_once 'header.php';
?>

<main class="container my-4">
    <section aria-label="Predstavitveni vrtiljak">
        <div id="glavniCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#glavniCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Prva slika"></button>
                <button type="button" data-bs-target="#glavniCarousel" data-bs-slide-to="1" aria-label="Druga slika"></button>
                <button type="button" data-bs-target="#glavniCarousel" data-bs-slide-to="2" aria-label="Tretja slika"></button>
            </div>
            <div class="carousel-inner rounded">
                <div class="carousel-item active">
                    <img src="img/slide-1.png" class="d-block w-100" alt="Spletno programiranje">
                </div>
                <div class="carousel-item">
                    <img src="img/slide-2.png" class="d-block w-100" alt="Seminarska naloga">
                </div>
                <div class="carousel-item">
                    <img src="img/slide-3.png" class="d-block w-100" alt="PHP in Bootstrap">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#glavniCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Nazaj</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#glavniCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Naprej</span>
            </button>
        </div>
    </section>

    <section class="content-section mt-4">
        <h1 class="h3 mb-3">Pregled podatkov</h1>
        <p>Spodaj sta dve preprosti Bootstrap tabeli z generičnimi podatki.</p>

        <h2 class="h5 mt-4">Prva tabela</h2>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Ime</th>
                        <th>Kategorija</th>
                        <th>Status</th>
                        <th>Opomba</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td>Vnos <?php echo $i; ?></td>
                            <td>Kategorija <?php echo (($i - 1) % 3) + 1; ?></td>
                            <td><?php echo $i % 2 === 0 ? 'Aktivno' : 'V pregledu'; ?></td>
                            <td>Lorem ipsum dolor sit amet.</td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>

        <h2 class="h5 mt-4">Druga tabela</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Predmet</th>
                        <th>Nosilec</th>
                        <th>Ure</th>
                        <th>Ocena</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td>Predmet <?php echo $i; ?></td>
                            <td>Profesor <?php echo chr(64 + $i); ?></td>
                            <td><?php echo 15 + $i; ?></td>
                            <td><?php echo ($i % 5) + 6; ?></td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once 'footer.php'; ?>
