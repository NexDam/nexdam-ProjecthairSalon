<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - Nexdam Hair Salon' : 'Nexdam Hair Salon'; ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="logo">Nexdam <span>Hair Salon</span></a>
        <nav class="main-nav" id="mainNav">
            <a href="index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">Home</a>
            <a href="servizi.php" class="<?php echo $currentPage === 'servizi.php' ? 'active' : ''; ?>">Servizi</a>
            <a href="galleria.php" class="<?php echo $currentPage === 'galleria.php' ? 'active' : ''; ?>">Galleria</a>
            <a href="contatti.php" class="<?php echo $currentPage === 'contatti.php' ? 'active' : ''; ?>">Contatti</a>
            <a href="prenota.php" class="btn-nav <?php echo $currentPage === 'prenota.php' ? 'active' : ''; ?>">Prenota Ora</a>
        </nav>
        <button class="nav-toggle" id="navToggle" aria-label="Apri menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
