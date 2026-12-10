<?php
require_once '../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$azione = $_GET['azione'] ?? 'vedi';

// Salva nuovo/modifica
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dati = [
        $_POST['nome'], $_POST['razza'], $_POST['sesso'], 
        $_POST['data_nascita'] ?: null, $_POST['mantello'], 
        $_POST['microchip'], $_POST['peso_kg'] ?: null, 
        $_POST['altezza_cm'] ?: null, $_POST['box_numero'], 
        $_POST['note']
    ];
    
    if ($id > 0) {
        $pdo->prepare("UPDATE cavalli SET nome=?, razza=?, sesso=?, data_nascita=?, 
            mantello=?, microchip=?, peso_kg=?, altezza_cm=?, box_numero=?, note=? 
            WHERE id=?")->execute([...$dati, $id]);
    } else {
        $pdo->prepare("INSERT INTO cavalli (nome, razza, sesso, data_nascita, mantello, 
            microchip, peso_kg, altezza_cm, box_numero, note) VALUES (?,?,?,?,?,?,?,?,?,?)")
            ->execute($dati);
        $id = $pdo->lastInsertId();
    }
    header("Location: cavallo_scheda.php?id=$id&msg=salvato");
    exit;
}

// Carica dati esistenti
$cavallo = null;
$scadenzeCavallo = [];
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT c.*, GROUP_CONCAT(CONCAT(p.nome, ' ', p.cognome) SEPARATOR ', ') AS proprietari
        FROM cavalli c
        LEFT JOIN cavalli_proprietari cp ON c.id = cp.cavallo_id
        LEFT JOIN proprietari p ON cp.proprietario_id = p.id
        WHERE c.id = ?
        GROUP BY c.id");
    $stmt->execute([$id]);
    $cavallo = $stmt->fetch() ?: null;
    
    $stmt = $pdo->prepare("SELECT * FROM scadenze WHERE cavallo_id = ? ORDER BY data_prossimo ASC");
    $stmt->execute([$id]);
    $scadenzeCavallo = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title><?= $cavallo ? htmlspecialchars($cavallo['nome']) : 'Nuovo Cavallo' ?> - EquiManage</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header class="header">
        <h1>EquiManage Lite</h1>
        <nav class="nav">
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="cavalli.php">🐴 Cavalli</a>
            <a href="proprietari.php">👤 Proprietari</a>
            <a href="scadenze.php">📅 Scadenze</a>
        </nav>
    </header>

    <main class="container">
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'salvato'): ?>
            <div class="messaggio messaggio-successo">✅ Salvato con successo!</div>
        <?php endif; ?>

        <?php if ($azione === 'nuovo' || !$cavallo): ?>
            <!-- FORM NUOVO CAVALLO -->
            <div class="card">
                <h2>➕ Nuovo Cavallo</h2>
                <form method="POST">
                    <div class="form-riga">
                        <div class="form-gruppo">
                            <label>Nome *</label>
                            <input type="text" name="nome" required>
                        </div>
                        <div class="form-gruppo">
                            <label>Razza</label>
                            <input type="text" name="razza" placeholder="es. Anglo-Arabo">
                        </div>
                    </div>
                    <div class="form-riga">
                        <div class="form-gruppo">
                            <label>Sesso</label>
                            <select name="sesso">
                                <option value="Maschio">Maschio</option>
                                <option value="Femmina">Femmina</option>
                            </select>
                        </div>
                        <div class="form-gruppo">
                            <label>Data di Nascita</label>
                            <input type="date" name="data_nascita">
                        </div>
                    </div>
                    <div class="form-riga">
                        <div class="form-gruppo">
                            <label>Mantello</label>
                            <input type="text" name="mantello" placeholder="es. Baio, Morello...">
                        </div>
                        <div class="form-gruppo">
                            <label>Microchip</label>
                            <input type="text" name="microchip">
                        </div>
                    </div>
                    <div class="form-riga">
                        <div class="form-gruppo">
                            <label>Peso (kg)</label>
                            <input type="number" step="0.1" name="peso_kg">
                        </div>
                        <div class="form-gruppo">
                            <label>Altezza (cm)</label>
                            <input type="number" name="altezza_cm">
                        </div>
                    </div>
                    <div class="form-gruppo">
                        <label>Numero Box</label>
                        <input type="text" name="box_numero">
                    </div>
                    <div class="form-gruppo">
                        <label>Note</label>
                        <textarea name="note" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primario">💾 Salva Cavallo</button>
                    <a href="cavalli.php" class="btn btn-secondario">Annulla</a>
                </form>
            </div>

        <?php else: ?>
            <!-- SCHEDA TECNICA -->
            <div class="card">
                <div class="scheda-header">
                    <div class="scheda-foto">🐴</div>
                    <div class="scheda-info">
                        <h2><?= htmlspecialchars($cavallo['nome']) ?></h2>
                        <p style="color: #666;"><?= htmlspecialchars($cavallo['razza'] ?? 'Razza non specificata') ?> • <?= $cavallo['sesso'] ?></p>
                        
                        <div class="scheda-meta">
                            <div class="meta-item">
                                <strong>Età</strong>
                                <?= $cavallo['data_nascita'] ? calcolaEta($cavallo['data_nascita']) : 'Non specificata' ?>
                            </div>
                            <div class="meta-item">
                                <strong>Mantello</strong>
                                <?= htmlspecialchars($cavallo['mantello'] ?? '-') ?>
                            </div>
                            <div class="meta-item">
                                <strong>Peso</strong>
                                <?= $cavallo['peso_kg'] ? $cavallo['peso_kg'] . ' kg' : '-' ?>
                            </div>
                            <div class="meta-item">
                                <strong>Altezza</strong>
                                <?= $cavallo['altezza_cm'] ? $cavallo['altezza_cm'] . ' cm' : '-' ?>
                            </div>
                            <div class="meta-item">
                                <strong>Box</strong>
                                <?= htmlspecialchars($cavallo['box_numero'] ?? '-') ?>
                            </div>
                            <div class="meta-item">
                                <strong>Microchip</strong>
                                <?= htmlspecialchars($cavallo['microchip'] ?? '-') ?>
                            </div>
                        </div>
                        
                        <?php if ($cavallo['note']): ?>
                            <div style="margin-top: 1rem; background: #fffde7; padding: 1rem; border-radius: 6px; border-left: 3px solid #f9a825;">
                                <strong>📝 Note:</strong> <?= nl2br(htmlspecialchars($cavallo['note'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Scadenze del Cavallo -->
            <div class="card">
                <h2>📅 Scadenze e Interventi</h2>
                <?php if (empty($scadenzeCavallo)): ?>
                    <p style="color: #666;">Nessuna scadenza registrata.</p>
                <?php else: ?>
                    <table class="tabella">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Descrizione</th>
                                <th>Ultimo</th>
                                <th>Prossimo</th>
                                <th>Mancano</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($scadenzeCavallo as $s): 
                                $giorni = giorniMancanti($s['data_prossimo']);
                                $classe = classeScadenza($giorni);
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($s['tipo']) ?></strong></td>
                                <td><?= htmlspecialchars($s['descrizione'] ?? '-') ?></td>
                                <td><?= $s['data_ultimo'] ? date('d/m/Y', strtotime($s['data_ultimo'])) : '-' ?></td>
                                <td><?= date('d/m/Y', strtotime($s['data_prossimo'])) ?></td>
                                <td><span class="badge <?= $classe ?>"><?= etichettaScadenza($giorni) ?></span></td>
                                <td><?= htmlspecialchars($s['note'] ?? '-') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
                <div style="margin-top: 1rem;">
                    <a href="scadenze.php?cavallo_id=<?= $id ?>" class="btn btn-primario">➕ Aggiungi Scadenza</a>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>