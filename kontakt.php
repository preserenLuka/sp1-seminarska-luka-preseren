<?php
$naslovStrani = 'Kontakt - Seminarska naloga';
$napake = [];
$uspeh = false;
$ime = '';
$email = '';
$telefon = '';
$sporocilo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime = trim($_POST['ime'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $sporocilo = trim($_POST['sporocilo'] ?? '');

    if ($ime === '' || $email === '' || $telefon === '' || $sporocilo === '') {
        $napake[] = 'Vsa polja morajo biti izpolnjena.';
    }

    if ($ime !== '' && !preg_match('/^[\p{L}\s]+$/u', $ime)) {
        $napake[] = 'Ime in priimek lahko vsebujeta samo črke in presledke.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $napake[] = 'E-mail naslov ni pravilne oblike.';
    }

    if ($telefon !== '' && !preg_match('/^[0-9]+$/', $telefon)) {
        $napake[] = 'Telefon lahko vsebuje samo številke.';
    }

    $uspeh = count($napake) === 0;
}

require_once 'header.php';
?>

<main class="container my-4">
    <section class="content-section">
        <h1 class="h3 mb-3">Kontakt</h1>

        <?php if (!empty($napake)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($napake as $napaka): ?>
                        <li><?php echo htmlspecialchars($napaka); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($uspeh): ?>
            <div class="alert alert-success">Vaše povpraševanje je uspešno poslano.</div>
        <?php endif; ?>

        <form method="post" action="kontakt.php">
            <div class="mb-3">
                <label for="ime" class="form-label">Ime in priimek</label>
                <input type="text" class="form-control" id="ime" name="ime" required pattern="[A-Za-zČŠŽčšžĆćĐđ\s]+" value="<?php echo htmlspecialchars($ime); ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail naslov</label>
                <input type="email" class="form-control" id="email" name="email" required value="<?php echo htmlspecialchars($email); ?>">
            </div>
            <div class="mb-3">
                <label for="telefon" class="form-label">Telefon</label>
                <input type="tel" class="form-control" id="telefon" name="telefon" required pattern="[0-9]+" value="<?php echo htmlspecialchars($telefon); ?>">
            </div>
            <div class="mb-3">
                <label for="sporocilo" class="form-label">Sporočilo</label>
                <textarea class="form-control" id="sporocilo" name="sporocilo" rows="5" required><?php echo htmlspecialchars($sporocilo); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Potrditev</button>
        </form>
    </section>
</main>

<?php require_once 'footer.php'; ?>
