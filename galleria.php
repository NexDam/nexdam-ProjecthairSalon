<?php
require_once 'config/db.php';
$pageTitle = 'Galleria';

$immagini = $pdo->query("SELECT * FROM galleria ORDER BY creato_il DESC")->fetchAll();

require_once 'includes/header.php';
?>

<section class="hero" style="padding: 70px 0;">
    <div class="container">
        <h1>La Nostra <span>Galleria</span></h1>
        <p>Alcuni dei lavori realizzati dal nostro team negli ultimi mesi.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($immagini)): ?>
            <div class="grid grid-4">
                <?php for ($i = 1; $i <= 8; $i++): ?>
                    <div class="gallery-item">Foto <?php echo $i; ?></div>
                <?php endfor; ?>
            </div>
            <p class="section-subtitle" style="margin-top:30px;">Nessuna immagine ancora caricata: queste sono anteprime di esempio. L'amministratore può aggiungere foto reali dal pannello admin.</p>
        <?php else: ?>
            <div class="grid grid-4">
                <?php foreach ($immagini as $img): ?>
                    <div class="gallery-item">
                        <img src="uploads/<?php echo htmlspecialchars($img['immagine']); ?>" alt="<?php echo htmlspecialchars($img['titolo'] ?? ''); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
