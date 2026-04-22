<?php
require_once '../includes/functions.php';

// Salva scadenza
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dati = [
        $_POST['cavallo_id'], $_POST['tipo'], $_POST['descrizione'],
        $_POST['data_ultimo'] ?: null, $_POST['data_prossimo'], $_POST['note']
    ];
    if (!empty($_POST['id'])) {
        $pdo->prepare("UPDATE scadenze SET cavallo_id=?, tipo=?, descrizione=?, data_ultimo=?, data_prossimo=?, note=? WHERE id=?")
            ->execute([...$dati, $_POST['id']]);
    } else {
        $pdo->prepare("INSERT INTO scadenze (cavallo_id, tipo, descrizione, data_ultimo, data_prossimo, note) VALUES (?,?,?,?,?,?)")
            ->execute($dati);
    }
    header('Location: scadenze.php?msg=salvato');
    exit;
}

// Elimina
if (isset($_GET['elimina'])) {
    $pdo->prepare("DELETE FROM scadenze WHERE id = ?")->execute([(int)$_GET['elimina']]);
    header('Location: scadenze.php?msg=eliminato');
    exit;
}

// Completa scadenza
if (isset($_GET['completa'])) {
    $id = (int)$_GET['completa'];
    $pdo->prepare("UPDATE scadenze SET stato='Completata' WHERE id=?")->execute([$id]);
    header('Location: scadenze.php?msg=completata');
    exit;
}

$cavalloPreselezionato = $_GET['cavallo_id'] ?? '';
$cavalli = $pdo->query("SELECT id, nome FROM cavalli ORDER BY nome")->fetchAll();

$sql = "SELECT s.*, c.nome AS cavallo_nome FROM scadenze s 
        JOIN cavalli c ON s.cavallo_id = c.id 
        WHERE s.stato != 'Completata'
        ORDER BY s.data_prossimo ASC";
$scadenze = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Scadenze - EquiManage Lite</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header class="header">
        <h1>EquiManage Lite</h1>
        <nav class="nav">
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="cavalli.php">🐴 Cavalli</a>
            <a href="proprietari.php">👤 Proprietari</a>
            <a href="scadenze.php" class="attivo">📅 Scadenze</a>
        </nav>
    </header>

    <main class="container">
        <h2 style="color: var(--colore-primario); margin-bottom: 1rem;">📅 Gestione Scadenze</h2>
        
        <?php if (isset($_GET['msg'])): ?>
            <div class="messaggio messaggio-successo">Operazione completata!</div>
        <?php endif; ?>

        <!-- Form -->
        <div class="card" style="margin-bottom: 2rem;">
            <h3>➕ Nuova Scadenza</h3>
            <form method="POST">
                <div class="form-riga">
                    <div class="form-gruppo">
                        <label>Cavallo *</label>
                        <select name="cavallo_id" required>
                            <option value="">Seleziona...</option>
                            <?php foreach ($cavalli as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $cavalloPreselezionato == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nome']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-gruppo">
                        <label>Tipo *</label>
                        <select name="tipo" required>
                            <option value="Vaccino">💉 Vaccino</option>
                            <option value="Maniscalco">🔨 Maniscalco</option>
                            <option value="Dentista">🦷 Dentista</option>
                            <option value="Sverminazione">💊 Sverminazione</option>
                            <option value="Altro">📋 Altro</option>
                        </select>
                    </div>
                </div>
                <div class="form-gruppo">
                    <label>Descrizione</label>
                    <input type="text" name="descrizione" placeholder="es. Tetano + Influenza">
                </div>
                <div class="form-riga">
                    <div class="form-gruppo">
                        <label>Data Ultimo Intervento</label>
                        <input type="date" name="data_ultimo">
                    </div>
                    <div class="form-gruppo">
                        <label>Data Prossimo Intervento *</label>
                        <input type="date" name="data_prossimo" required>
                    </div>
                </div>
                <div class="form-gruppo">
                    <label>Note</label>
                    <textarea name="note" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-primario">💾 Salva Scadenza</button>
            </form>
        </div>

        <!-- Lista Scadenze -->
        <div class="card">
            <h3>⏰ Scadenze Attive</h3>
            <table class="tabella">
                <thead>
                    <tr>
                        <th>Cavallo</th>
                        <th>Tipo</th>
                        <th>Descrizione</th>
                        <th>Prossima Data</th>
                        <th>Mancano</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($scadenze as $s): 
                        $giorni = giorniMancanti($s['data_prossimo']);
                        $classe = classeScadenza($giorni);
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($s['cavallo_nome']) ?></strong></td>
                        <td><?= htmlspecialchars($s['tipo']) ?></td>
                        <td><?= htmlspecialchars($s['descrizione'] ?? '-') ?></td>
                        <td><?= date('d/m/Y', strtotime($s['data_prossimo'])) ?></td>
                        <td><span class="badge <?= $classe ?>"><?= etichettaScadenza($giorni) ?></span></td>
                        <td>
                            <a href="?completa=<?= $s['id'] ?>" class="btn btn-primario" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;" title="Segna come completata">✓</a>
                            <a href="?elimina=<?= $s['id'] ?>" class="btn btn-pericolo" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;" onclick="return confirm('Eliminare?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>