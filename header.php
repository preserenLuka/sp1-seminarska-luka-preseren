<?php
require_once 'menu.php';

$trenutnaStran = basename($_SERVER['PHP_SELF']);
$naslovStrani = $naslovStrani ?? 'Seminarska naloga';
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
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand fw-bold" href="index.php">SP1 seminarska</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#glavniMeni" aria-controls="glavniMeni" aria-expanded="false" aria-label="Preklopi meni">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="glavniMeni">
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
