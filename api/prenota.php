<?php
require_once __DIR__ . '/../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../prenota.php');
    exit;
}

function back_with_error(string $message, array $old = []): void
{
    $_SESSION['booking_error'] = $message;
    $_SESSION['old'] = $old;
    header('Location: ../prenota.php');
    exit;
}

$nome_cliente = trim($_POST['nome_cliente'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$servizio_id = (int)($_POST['servizio_id'] ?? 0);
$parrucchiere_id = !empty($_POST['parrucchiere_id']) ? (int)$_POST['parrucchiere_id'] : null;
$data_appuntamento = trim($_POST['data_appuntamento'] ?? '');
$ora_appuntamento = trim($_POST['ora_appuntamento'] ?? '');
$note = trim($_POST['note'] ?? '');

$old = compact('nome_cliente', 'email', 'telefono');

if ($nome_cliente === '' || $email === '' || $telefono === '' || $servizio_id <= 0 || $data_appuntamento === '' || $ora_appuntamento === '') {
    back_with_error('Compila tutti i campi obbligatori.', $old);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    back_with_error('Indirizzo email non valido.', $old);
}

if (!preg_match('/^[0-9+\s]{6,20}$/', $telefono)) {
    back_with_error('Numero di telefono non valido.', $old);
}

$dataObj = DateTime::createFromFormat('Y-m-d', $data_appuntamento);
if (!$dataObj || $dataObj < new DateTime('today')) {
    back_with_error('Seleziona una data valida (non passata).', $old);
}

$stmtServizio = $pdo->prepare('SELECT id FROM servizi WHERE id = ? AND attivo = 1');
$stmtServizio->execute([$servizio_id]);
if (!$stmtServizio->fetch()) {
    back_with_error('Il servizio selezionato non è valido.', $old);
}

if ($parrucchiere_id !== null) {
    $stmtParr = $pdo->prepare('SELECT id FROM parrucchieri WHERE id = ? AND attivo = 1');
    $stmtParr->execute([$parrucchiere_id]);
    if (!$stmtParr->fetch()) {
        $parrucchiere_id = null;
    }
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO prenotazioni (nome_cliente, email, telefono, servizio_id, parrucchiere_id, data_appuntamento, ora_appuntamento, note)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $nome_cliente,
        $email,
        $telefono,
        $servizio_id,
        $parrucchiere_id,
        $data_appuntamento,
        $ora_appuntamento,
        $note !== '' ? $note : null,
    ]);
} catch (PDOException $e) {
    back_with_error('Errore durante il salvataggio della prenotazione. Riprova più tardi.', $old);
}

$_SESSION['booking_success'] = 'Prenotazione inviata con successo! Ti contatteremo a breve per la conferma.';
header('Location: ../prenota.php');
exit;
