<?php
$naslovStrani = 'O meni - Seminarska naloga';
require_once 'header.php';
?>

<main class="container my-4">
    <section class="content-section">
        <div class="row g-4 align-items-start">
            <div class="col-md-4">
                <img src="img/profil.png" class="img-fluid rounded shadow-sm" alt="Luka Prešeren">
            </div>
            <div class="col-md-8">
                <h1 class="h3">Luka Prešeren</h1>
                <p class="text-muted mb-3">Študentska številka: 35250456</p>
                <p>Sem študent računalništva in spletnih tehnologij, ki ga najbolj zanimajo spletni razvoj, programiranje in delo z različnimi informacijskimi sistemi.</p>
                <p>Pri svojih projektih največ uporabljam JavaScript, TypeScript, React, HTML in CSS. Zanima me predvsem izdelava spletnih aplikacij, kjer lahko združim programiranje z oblikovanjem uporabniškega vmesnika.</p>
                <p>V prostem času se ukvarjam tudi s postavljanjem in upravljanjem domačega strežnika. Na njem preizkušam Docker, Linux, spletno gostovanje, baze podatkov ter različne odprtokodne aplikacije.</p>
                <p>Poleg tehnologije veliko časa namenjam športu. Največ igram odbojko, občasno pa obiskujem tudi fitnes. Od računalniških iger največ časa namenjam Rocket League, igram pa tudi Palworld, Counter-Strike in druge večigralske igre.</p>
                <p>Pri programiranju se najraje učim z izdelavo konkretnih projektov. Trenutno me najbolj zanimajo spletne aplikacije, uporabniški vmesniki, avtomatizacija ter povezovanje aplikacij z API-ji in podatkovnimi bazami.</p>
            </div>
        </div>
    </section>

    <section class="content-section mt-4">
        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="h5">Uporabne povezave</h2>
                <ul>
                    <li><a href="https://github.com/" target="_blank" rel="noopener">GitHub</a></li>
                    <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
                    <li><a href="https://getbootstrap.com/" target="_blank" rel="noopener">Bootstrap</a></li>
                    <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
                    <li><a href="https://stackoverflow.com/" target="_blank" rel="noopener">Stack Overflow</a></li>
                </ul>
            </div>
            <aside class="col-lg-6">
                <h2 class="h5">Najljubši filmi</h2>
                <ol>
                    <li>Interstellar</li>
                    <li>The Matrix</li>
                    <li>The Social Network</li>
                    <li>Ready Player One</li>
                    <li>Inception</li>
                </ol>
            </aside>
        </div>
    </section>

    <section class="content-section mt-4">
        <h2 class="h5">Tabela aktivnosti</h2>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Aktivnost</th>
                        <th>Dan</th>
                        <th>Trajanje</th>
                        <th>Opomba</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>Programiranje</td><td>Ponedeljek</td><td>2 uri</td><td>Delo na spletnem projektu</td></tr>
                    <tr><td>2</td><td>Fitnes</td><td>Torek</td><td>1,5 ure</td><td>Trening</td></tr>
                    <tr><td>3</td><td>Odbojka</td><td>Sreda</td><td>2 uri</td><td>Rekreacija</td></tr>
                    <tr><td>4</td><td>Učenje</td><td>Četrtek</td><td>2 uri</td><td>Spletno programiranje</td></tr>
                    <tr><td>5</td><td>Programiranje</td><td>Petek</td><td>2 uri</td><td>React in JavaScript</td></tr>
                    <tr><td>6</td><td>Gaming</td><td>Petek</td><td>2 uri</td><td>Rocket League</td></tr>
                    <tr><td>7</td><td>Odbojka</td><td>Sobota</td><td>2 uri</td><td>Igra s prijatelji</td></tr>
                    <tr><td>8</td><td>Strežnik</td><td>Sobota</td><td>1 ura</td><td>Docker in Linux</td></tr>
                    <tr><td>9</td><td>Projekt</td><td>Nedelja</td><td>2 uri</td><td>Razvoj aplikacije</td></tr>
                    <tr><td>10</td><td>Učenje</td><td>Nedelja</td><td>1 ura</td><td>Dokumentacija in vaje</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once 'footer.php'; ?>
