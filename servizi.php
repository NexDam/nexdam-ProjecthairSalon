<?php
require_once 'config/db.php';
$pageTitle = 'Servizi';

$servizi = $pdo->query("SELECT * FROM servizi WHERE attivo = 1 ORDER BY id")->fetchAll();

require_once 'includes/header.php';
?>

<section class="hero" style="padding: 70px 0;">
    <div class="container">
        <h1>I Nostri <span>Servizi</span></h1>
        <p>Una gamma completa di trattamenti per capelli, pensati su misura per te.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-3">
            <?php foreach ($servizi as $s): ?>
            <div class="card">
                <div class="card-img"><?php echo htmlspecialchars($s['nome']); ?></div>
                <div class="card-body">
                    <h3><?php echo htmlspecialchars($s['nome']); ?></h3>
                    <p><?php echo htmlspecialchars($s['descrizione']); ?></p>
                    <p style="margin-top:8px; font-size:.85rem; color:#999;">Durata: <?php echo (int)$s['durata_minuti']; ?> min</p>
                    <div class="price">&euro; <?php echo number_format($s['prezzo'], 2, ',', '.'); ?></div>
                    <a href="prenota.php?servizio=<?php echo (int)$s['id']; ?>" class="btn" style="margin-top:16px; width:100%; text-align:center;">Prenota</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
