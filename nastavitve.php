<?php
$naslovStrani = 'Nastavitve - Seminarska naloga';
$privzetaBarva = '#E6E6E6';
$privzetiUporabnik = 'anonimen';
$veljavnostPiskotka = time() + 60 * 60 * 24 * 30;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barva = $_POST['barvaOzadja'] ?? $privzetaBarva;
    $uporabnik = trim($_POST['uporabnikStrani'] ?? $privzetiUporabnik);

    if (!preg_match('/^#[0-9a-fA-F]{6}$/', $barva)) {
        $barva = $privzetaBarva;
    }

    if ($uporabnik === '') {
        $uporabnik = $privzetiUporabnik;
    }

    setcookie('barvaOzadja', $barva, $veljavnostPiskotka, '/');
    setcookie('uporabnikStrani', $uporabnik, $veljavnostPiskotka, '/');

    header('Location: nastavitve.php?shranjeno=1');
    exit;
}

require_once 'header.php';
?>

<main class="container my-4">
    <section class="content-section">
        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <h1 class="h3 mb-3">Nastavitve</h1>

                <?php if (isset($_GET['shranjeno'])): ?>
                    <div class="alert alert-success">Nastavitve so shranjene.</div>
                <?php endif; ?>

                <form method="post" action="nastavitve.php">
                    <div class="mb-3">
                        <label for="barvaOzadja" class="form-label">Barva ozadja</label>
                        <input type="color" class="form-control form-control-color" id="barvaOzadja" name="barvaOzadja" value="<?php echo htmlspecialchars($barvaOzadja); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="uporabnikStrani" class="form-label">Ime in priimek uporabnika</label>
                        <input type="text" class="form-control" id="uporabnikStrani" name="uporabnikStrani" value="<?php echo htmlspecialchars($uporabnikStrani); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Shrani</button>
                </form>
            </div>

            <aside class="col-lg-5">
                <div class="settings-preview">
                    <p class="mb-2 text-muted">Trenutne nastavitve</p>
                    <div class="d-flex align-items-center gap-3">
                        <span id="vzorecBarve" class="color-sample" style="background-color: <?php echo htmlspecialchars($barvaOzadja); ?>;"></span>
                        <div>
                            <strong id="izpisUporabnika"><?php echo htmlspecialchars($uporabnikStrani); ?></strong>
                            <div id="izpisBarve"><?php echo htmlspecialchars($barvaOzadja); ?></div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</main>

<?php require_once 'footer.php'; ?>
