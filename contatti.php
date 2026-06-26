<?php
$pageTitle = 'Contatti';
require_once 'includes/header.php';
?>

<section class="hero" style="padding: 70px 0;">
    <div class="container">
        <h1>Contatta<span>ci</span></h1>
        <p>Siamo qui per qualsiasi informazione o richiesta.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div>
            <div class="contact-info-card">
                <h4>Indirizzo</h4>
                <p>Via Roma 123, 20100 Milano (MI)</p>
            </div>
            <div class="contact-info-card">
                <h4>Telefono</h4>
                <p>+39 02 1234567</p>
            </div>
            <div class="contact-info-card">
                <h4>Email</h4>
                <p>info@nexdam-hairsalon.it</p>
            </div>
            <div class="contact-info-card">
                <h4>Orari di apertura</h4>
                <p>Lun - Ven: 9:00 - 19:30<br>Sabato: 9:00 - 18:00<br>Domenica: Chiuso</p>
            </div>
        </div>
        <div class="map-box">
            <iframe src="https://www.openstreetmap.org/export/embed.html?bbox=9.18%2C45.46%2C9.20%2C45.47&layer=mapnik" allowfullscreen loading="lazy"></iframe>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
