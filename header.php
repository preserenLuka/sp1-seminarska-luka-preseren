<?php
require_once 'menu.php';

$trenutnaStran = basename($_SERVER['PHP_SELF']);
$naslovStrani = $naslovStrani ?? 'Seminarska naloga';
$privzetaBarva = '#E6E6E6';
$privzetiUporabnik = 'anonimen';
$barvaOzadja = $_COOKIE['barvaOzadja'] ?? $privzetaBarva;
$uporabnikStrani = trim($_COOKIE['uporabnikStrani'] ?? $privzetiUporabnik);

if (!preg_match('/^#[0-9a-fA-F]{6}$/', $barvaOzadja)) {
    $barvaOzadja = $privzetaBarva;
}

if ($uporabnikStrani === '') {
    $uporabnikStrani = $privzetiUporabnik;
}

if (!isset($_COOKIE['barvaOzadja'])) {
    setcookie('barvaOzadja', $barvaOzadja, time() + 60 * 60 * 24 * 30, '/');
}

if (!isset($_COOKIE['uporabnikStrani'])) {
    setcookie('uporabnikStrani', $uporabnikStrani, time() + 60 * 60 * 24 * 30, '/');
}
?>
<!doctype html>
<html lang="sl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($naslovStrani); ?></title>
    <link rel="stylesheet" href="lib/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/stil.css">
</head>
<body style="--barva-ozadja: <?php echo htmlspecialchars($barvaOzadja); ?>;">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark site-navbar">
            <div class="container">
                <a class="navbar-brand fw-bold" href="index.php">SP1 seminarska</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#glavniMeni" aria-controls="glavniMeni" aria-expanded="false" aria-label="Preklopi meni">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="glavniMeni">
                    <div class="navbar-text user-label me-lg-3 mt-2 mt-lg-0">
                        Uporabnik: <strong><?php echo htmlspecialchars($uporabnikStrani); ?></strong>
                    </div>
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <?php foreach ($menu as $povezava => $naziv): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $trenutnaStran === $povezava ? 'active' : ''; ?>" href="<?php echo $povezava; ?>">
                                    <?php echo htmlspecialchars($naziv); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
