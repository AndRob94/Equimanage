<?php
require_once '../includes/functions.php';

// Gestione eliminazione
if (isset($_GET['elimina'])) {
    $id = (int)$_GET['elimina'];
    $pdo->prepare("DELETE FROM cavalli WHERE id = ?")->execute([$id]);
    header('Location: cavalli.php?msg=eliminato');
    exit;
}

$cavalli = getCavalli($pdo);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Cavalli - EquiManage Lite</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header class="header">
        <h1>EquiManage Lite</h1>
        <nav class="nav">
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="cavalli.php" class="attivo">🐴 Cavalli</a>
            <a href="proprietari.php">👤 Proprietari</a>
            <a href="scadenze.php">📅 Scadenze</a>
        </nav>
    </header>

    <main class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2 style="color: var(--colore-primario);">🐴 I Nostri Cavalli</h2>
            <a href="cavallo_scheda.php?azione=nuovo" class="btn btn-primario">➕ Aggiungi Cavallo</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'eliminato'): ?>
            <div class="messaggio messaggio-successo">Cavallo eliminato con successo.</div>
        <?php endif; ?>

        <div class="card">
            <table class="tabella">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Razza</th>
                        <th>Sesso</th>
                        <th>Età</th>
                        <th>Box</th>
                        <th>Proprietario/i</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cavalli as $c): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($c['nome']) ?></strong></td>
                        <td><?= htmlspecialchars($c['razza'] ?? '-') ?></td>
                        <td><?= $c['sesso'] ?></td>
                        <td><?= $c['data_nascita'] ? calcolaEta($c['data_nascita']) : '-' ?></td>
                        <td><?= htmlspecialchars($c['box_numero'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($c['proprietari'] ?? 'Nessuno') ?></td>
                        <td>
                            <a href="cavallo_scheda.php?id=<?= $c['id'] ?>" class="btn btn-secondario" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;">👁️ Scheda</a>
                            <a href="?elimina=<?= $c['id'] ?>" class="btn btn-pericolo" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;" onclick="return confirm('Sei sicuro?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>