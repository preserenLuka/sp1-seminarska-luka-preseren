<?php
$naslovStrani = 'Domov - Seminarska naloga';
require_once 'header.php';
?>

<main class="container my-4">
    <section aria-label="Predstavitveni vrtiljak">
        <div id="glavniCarousel" class="carousel slide shadow-sm" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="false">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#glavniCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Prva slika"></button>
                <button type="button" data-bs-target="#glavniCarousel" data-bs-slide-to="1" aria-label="Druga slika"></button>
                <button type="button" data-bs-target="#glavniCarousel" data-bs-slide-to="2" aria-label="Tretja slika"></button>
            </div>
            <div class="carousel-inner rounded">
                <div class="carousel-item active">
                    <img src="img/code.png" class="d-block w-100" alt="Urejanje kode v razvojnem okolju">
                </div>
                <div class="carousel-item">
                    <img src="img/home-server.jpg" class="d-block w-100" alt="Domači strežnik">
                </div>
                <div class="carousel-item">
                    <img src="img/vb.jpg" class="d-block w-100" alt="Odbojka v prostem času">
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
            <div class="carousel-progress" aria-hidden="true">
                <div id="carouselProgressBar" class="carousel-progress-bar"></div>
            </div>
        </div>
    </section>

    <section class="content-section mt-4">
        <h1 class="h3 mb-3">Pregled podatkov</h1>
        <p>Spodaj sta dve Bootstrap tabeli z osebnimi projekti in tehnologijami, ki jih najpogosteje uporabljam.</p>

        <h2 class="h5 mt-4">Moji projekti</h2>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Projekt</th>
                        <th>Kategorija</th>
                        <th>Tehnologije</th>
                        <th>Status</th>
                        <th>Opomba</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>Gym Tracker</td><td>Spletna aplikacija</td><td>React, TypeScript</td><td>Aktiven</td><td>Spremljanje treningov</td></tr>
                    <tr><td>2</td><td>Home Server</td><td>Strežnik</td><td>Linux, Docker</td><td>Aktiven</td><td>Gostovanje aplikacij</td></tr>
                    <tr><td>3</td><td>Photo Server</td><td>Strežnik</td><td>Immich, Docker</td><td>Aktiven</td><td>Hramba fotografij</td></tr>
                    <tr><td>4</td><td>Heat Map</td><td>Spletna aplikacija</td><td>React, API</td><td>Razvoj</td><td>Vizualizacija podatkov</td></tr>
                    <tr><td>5</td><td>Portfolio</td><td>Spletna stran</td><td>HTML, CSS</td><td>Načrtovan</td><td>Predstavitev projektov</td></tr>
                    <tr><td>6</td><td>To-Do aplikacija</td><td>JavaScript</td><td>JS, Bootstrap</td><td>Končano</td><td>Študijska naloga</td></tr>
                    <tr><td>7</td><td>XML Parser</td><td>Orodje</td><td>JavaScript</td><td>Razvoj</td><td>Obdelava XML datotek</td></tr>
                    <tr><td>8</td><td>Monitoring</td><td>Strežnik</td><td>Zabbix</td><td>Testiranje</td><td>Spremljanje naprav</td></tr>
                    <tr><td>9</td><td>Cloud Storage</td><td>Strežnik</td><td>Nextcloud</td><td>Aktiven</td><td>Zasebna shramba</td></tr>
                    <tr><td>10</td><td>Seminar SP</td><td>Spletna stran</td><td>PHP, Bootstrap</td><td>V izdelavi</td><td>Seminarska naloga</td></tr>
                </tbody>
            </table>
        </div>

        <h2 class="h5 mt-4">Tehnologije, ki jih uporabljam</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Tehnologija</th>
                        <th>Področje</th>
                        <th>Izkušnje</th>
                        <th>Pogostost uporabe</th>
                        <th>Namen</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>HTML</td><td>Frontend</td><td>Dobre</td><td>Pogosto</td><td>Struktura spletnih strani</td></tr>
                    <tr><td>2</td><td>CSS</td><td>Frontend</td><td>Dobre</td><td>Pogosto</td><td>Oblikovanje</td></tr>
                    <tr><td>3</td><td>JavaScript</td><td>Programiranje</td><td>Dobre</td><td>Pogosto</td><td>Interaktivnost</td></tr>
                    <tr><td>4</td><td>TypeScript</td><td>Programiranje</td><td>Dobre</td><td>Pogosto</td><td>Spletne aplikacije</td></tr>
                    <tr><td>5</td><td>React</td><td>Frontend</td><td>Dobre</td><td>Pogosto</td><td>Uporabniški vmesniki</td></tr>
                    <tr><td>6</td><td>Bootstrap</td><td>Frontend</td><td>Srednje</td><td>Občasno</td><td>Hitro oblikovanje</td></tr>
                    <tr><td>7</td><td>PHP</td><td>Backend</td><td>Osnovne</td><td>Občasno</td><td>Strežniška logika</td></tr>
                    <tr><td>8</td><td>PostgreSQL</td><td>Podatkovne baze</td><td>Srednje</td><td>Občasno</td><td>Hramba podatkov</td></tr>
                    <tr><td>9</td><td>Docker</td><td>DevOps</td><td>Srednje</td><td>Pogosto</td><td>Gostovanje storitev</td></tr>
                    <tr><td>10</td><td>Linux</td><td>Strežniki</td><td>Srednje</td><td>Pogosto</td><td>Upravljanje strežnika</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once 'footer.php'; ?>
