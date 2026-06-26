<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id > 0 && $action === 'delete') {
        $pdo->prepare('DELETE FROM prenotazioni WHERE id = ?')->execute([$id]);
    } elseif ($id > 0 && in_array($action, ['in_attesa', 'confermata', 'annullata'], true)) {
        $pdo->prepare('UPDATE prenotazioni SET stato = ? WHERE id = ?')->execute([$action, $id]);
    }
    header('Location: dashboard.php');
    exit;
}

$prenotazioni = $pdo->query(
    "SELECT pr.*, s.nome AS servizio_nome, p.nome AS parrucchiere_nome
     FROM prenotazioni pr
     JOIN servizi s ON s.id = pr.servizio_id
     LEFT JOIN parrucchieri p ON p.id = pr.parrucchiere_id
     ORDER BY pr.data_appuntamento DESC, pr.ora_appuntamento DESC"
)->fetchAll();

$totale = count($prenotazioni);
$inAttesa = count(array_filter($prenotazioni, fn($p) => $p['stato'] === 'in_attesa'));
$confermate = count(array_filter($prenotazioni, fn($p) => $p['stato'] === 'confermata'));
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Nexdam Hair Salon</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<div class="admin-bar">
    <div class="container">
        <span>Ciao, <?php echo htmlspecialchars($_SESSION['admin_username']); ?> — Nexdam Hair Salon Admin</span>
        <a href="logout.php">Esci</a>
    </div>
</div>

<div class="container" style="padding: 40px 24px;">
    <h2 style="margin-bottom: 24px;">Prenotazioni</h2>

    <div class="grid grid-3" style="margin-bottom: 36px;">
        <div class="card"><div class="card-body"><h3><?php echo $totale; ?></h3><p>Prenotazioni totali</p></div></div>
        <div class="card"><div class="card-body"><h3><?php echo $inAttesa; ?></h3><p>In attesa di conferma</p></div></div>
        <div class="card"><div class="card-body"><h3><?php echo $confermate; ?></h3><p>Confermate</p></div></div>
    </div>

    <div style="overflow-x:auto;">
    <table class="admin-table">
        <thead>
        <tr>
            <th>Cliente</th>
            <th>Contatti</th>
            <th>Servizio</th>
            <th>Parrucchiere</th>
            <th>Data / Ora</th>
            <th>Stato</th>
            <th>Azioni</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($prenotazioni)): ?>
            <tr><td colspan="7">Nessuna prenotazione presente.</td></tr>
        <?php endif; ?>
        <?php foreach ($prenotazioni as $p): ?>
            <tr>
                <td><?php echo htmlspecialchars($p['nome_cliente']); ?></td>
                <td><?php echo htmlspecialchars($p['email']); ?><br><?php echo htmlspecialchars($p['telefono']); ?></td>
                <td><?php echo htmlspecialchars($p['servizio_nome']); ?></td>
                <td><?php echo htmlspecialchars($p['parrucchiere_nome'] ?? '—'); ?></td>
                <td><?php echo htmlspecialchars($p['data_appuntamento']); ?> <?php echo substr($p['ora_appuntamento'], 0, 5); ?></td>
                <td><span class="badge badge-<?php echo $p['stato']; ?>"><?php echo str_replace('_', ' ', $p['stato']); ?></span></td>
                <td>
                    <?php if ($p['stato'] !== 'confermata'): ?>
                    <form class="action-form" method="POST">
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <input type="hidden" name="action" value="confermata">
                        <button type="submit" class="link-btn">Confermare</button>
                    </form>
                    <?php endif; ?>
                    <?php if ($p['stato'] !== 'annullata'): ?>
                    <form class="action-form" method="POST">
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <input type="hidden" name="action" value="annullata">
                        <button type="submit" class="link-btn">Annullare</button>
                    </form>
                    <?php endif; ?>
                    <form class="action-form" method="POST" onsubmit="return confirm('Eliminare questa prenotazione?');">
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <input type="hidden" name="action" value="delete">
                        <button type="submit" class="link-btn" style="color:#a32a2a;">Elimina</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
</body>
</html>
