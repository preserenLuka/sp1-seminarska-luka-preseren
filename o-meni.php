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
                <p class="text-muted mb-3">Študentska številka: TODO_STUDENTSKA_STEVILKA</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer vitae justo sed sem volutpat faucibus.</p>
                <p>Praesent euismod, libero at fermentum cursus, erat nibh tincidunt arcu, vitae pretium mi sem sed enim.</p>
                <p>Aliquam erat volutpat. Donec posuere, magna sit amet bibendum finibus, neque erat gravida mi, sed facilisis nisi justo sed urna.</p>
                <p>Curabitur quis dui non magna consequat lacinia. Sed vel ipsum sit amet augue pulvinar blandit.</p>
                <p>Morbi in orci sit amet lorem tincidunt tincidunt. Suspendisse potenti. Nam non sem nec arcu cursus feugiat.</p>
            </div>
        </div>
    </section>

    <section class="content-section mt-4">
        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="h5">Uporabne povezave</h2>
                <ul>
                    <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
                    <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
                    <li><a href="https://getbootstrap.com/" target="_blank" rel="noopener">Bootstrap</a></li>
                    <li><a href="https://www.php.net/" target="_blank" rel="noopener">PHP</a></li>
                    <li><a href="https://www.famnit.upr.si/" target="_blank" rel="noopener">UP FAMNIT</a></li>
                </ul>
            </div>
            <aside class="col-lg-6">
                <h2 class="h5">Najljubši filmi</h2>
                <ol>
                    <li>The Shawshank Redemption</li>
                    <li>Interstellar</li>
                    <li>Inception</li>
                    <li>The Matrix</li>
                    <li>Forrest Gump</li>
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
                    <tr><td>1</td><td>Programiranje</td><td>Ponedeljek</td><td>2 uri</td><td>Vaje</td></tr>
                    <tr><td>2</td><td>Branje</td><td>Torek</td><td>1 ura</td><td>Članek</td></tr>
                    <tr><td>3</td><td>Šport</td><td>Sreda</td><td>1 ura</td><td>Tek</td></tr>
                    <tr><td>4</td><td>Učenje</td><td>Četrtek</td><td>3 ure</td><td>Izpit</td></tr>
                    <tr><td>5</td><td>Projekt</td><td>Petek</td><td>2 uri</td><td>Seminarska</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once 'footer.php'; ?>
