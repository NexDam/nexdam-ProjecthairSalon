<?php
require_once 'config/db.php';
$pageTitle = 'Home';

$servizi = $pdo->query("SELECT * FROM servizi WHERE attivo = 1 ORDER BY id LIMIT 3")->fetchAll();
$team = $pdo->query("SELECT * FROM parrucchieri WHERE attivo = 1 ORDER BY id")->fetchAll();

require_once 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <h1>Bellezza, stile e <span>cura</span> per i tuoi capelli</h1>
        <p>Nexdam Hair Salon è il punto di riferimento per chi cerca qualità, professionalità e un'esperienza unica di bellezza.</p>
        <a href="prenota.php" class="btn">Prenota il tuo appuntamento</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">I Nostri Servizi</h2>
        <p class="section-subtitle">Scopri la gamma di trattamenti pensati per valorizzare la tua bellezza.</p>
        <div class="grid grid-3">
            <?php foreach ($servizi as $s): ?>
            <div class="card">
                <div class="card-img"><?php echo htmlspecialchars($s['nome']); ?></div>
                <div class="card-body">
                    <h3><?php echo htmlspecialchars($s['nome']); ?></h3>
                    <p><?php echo htmlspecialchars($s['descrizione']); ?></p>
                    <div class="price">&euro; <?php echo number_format($s['prezzo'], 2, ',', '.'); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center; margin-top: 40px;">
            <a href="servizi.php" class="btn">Vedi tutti i servizi</a>
        </div>
    </div>
</section>

<section class="section bg-alt">
    <div class="container">
        <h2 class="section-title">Il Nostro Team</h2>
        <p class="section-subtitle">Professionisti esperti pronti a realizzare il look che desideri.</p>
        <div class="grid grid-3">
            <?php foreach ($team as $t): ?>
            <div class="card team-card">
                <div class="team-photo">&#9986;</div>
                <div class="card-body">
                    <h3><?php echo htmlspecialchars($t['nome']); ?></h3>
                    <p><?php echo htmlspecialchars($t['ruolo']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container" style="text-align:center;">
        <h2 class="section-title">Pronto per il tuo nuovo look?</h2>
        <p class="section-subtitle">Prenota online in pochi click, scegli il servizio, la data e l'orario che preferisci.</p>
        <a href="prenota.php" class="btn">Prenota Ora</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
