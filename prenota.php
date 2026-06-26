<?php
require_once 'config/db.php';
$pageTitle = 'Prenota';

$servizi = $pdo->query("SELECT * FROM servizi WHERE attivo = 1 ORDER BY nome")->fetchAll();
$parrucchieri = $pdo->query("SELECT * FROM parrucchieri WHERE attivo = 1 ORDER BY nome")->fetchAll();
$servizioPreselezionato = isset($_GET['servizio']) ? (int)$_GET['servizio'] : 0;

if (isset($_SESSION)) { /* noop, header.php avvia la sessione */ }

require_once 'includes/header.php';
?>

<section class="hero" style="padding: 70px 0;">
    <div class="container">
        <h1>Prenota il tuo <span>Appuntamento</span></h1>
        <p>Compila il form e ti confermeremo la disponibilità il prima possibile.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="form-box">
            <?php if (isset($_SESSION['booking_success'])): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['booking_success']); unset($_SESSION['booking_success']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['booking_error'])): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['booking_error']); unset($_SESSION['booking_error']); ?></div>
            <?php endif; ?>

            <form id="bookingForm" action="api/prenota.php" method="POST">
                <div class="form-grid">
                    <div class="form-row">
                        <label for="nome_cliente">Nome e Cognome *</label>
                        <input type="text" id="nome_cliente" name="nome_cliente" required maxlength="100" value="<?php echo htmlspecialchars($_SESSION['old']['nome_cliente'] ?? ''); ?>">
                    </div>
                    <div class="form-row">
                        <label for="telefono">Telefono *</label>
                        <input type="tel" id="telefono" name="telefono" required maxlength="30" value="<?php echo htmlspecialchars($_SESSION['old']['telefono'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required maxlength="150" value="<?php echo htmlspecialchars($_SESSION['old']['email'] ?? ''); ?>">
                </div>

                <div class="form-grid">
                    <div class="form-row">
                        <label for="servizio_id">Servizio *</label>
                        <select id="servizio_id" name="servizio_id" required>
                            <option value="">Seleziona un servizio</option>
                            <?php foreach ($servizi as $s): ?>
                                <option value="<?php echo $s['id']; ?>" <?php echo ($servizioPreselezionato === (int)$s['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($s['nome']); ?> - &euro; <?php echo number_format($s['prezzo'], 2, ',', '.'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label for="parrucchiere_id">Parrucchiere (opzionale)</label>
                        <select id="parrucchiere_id" name="parrucchiere_id">
                            <option value="">Nessuna preferenza</option>
                            <?php foreach ($parrucchieri as $p): ?>
                                <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nome']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-row">
                        <label for="data_appuntamento">Data *</label>
                        <input type="date" id="data_appuntamento" name="data_appuntamento" required>
                    </div>
                    <div class="form-row">
                        <label for="ora_appuntamento">Ora *</label>
                        <input type="time" id="ora_appuntamento" name="ora_appuntamento" required min="09:00" max="19:30">
                    </div>
                </div>

                <div class="form-row">
                    <label for="note">Note (opzionale)</label>
                    <textarea id="note" name="note" rows="4" maxlength="500"></textarea>
                </div>

                <button type="submit" class="btn" style="width:100%;">Invia Richiesta di Prenotazione</button>
            </form>
        </div>
    </div>
</section>

<?php
unset($_SESSION['old']);
require_once 'includes/footer.php';
?>
