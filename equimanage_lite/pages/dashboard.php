<?php
// ============================================================
// EquiManage Lite - Dashboard Principale
// ============================================================

require_once '../includes/functions.php';

// Contatori
$totCavalli = $pdo->query("SELECT COUNT(*) FROM cavalli")->fetchColumn();
$totProprietari = $pdo->query("SELECT COUNT(*) FROM proprietari")->fetchColumn();
$scadenzeUrgenti = $pdo->query("SELECT COUNT(*) FROM scadenze 
    WHERE data_prossimo <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) 
    AND stato != 'Completata'")->fetchColumn();

$scadenze = getScadenzeImminenti($pdo);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EquiManage Lite</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header class="header">
        <h1>EquiManage Lite</h1>
        <nav class="nav">
            <a href="dashboard.php" class="attivo">🏠 Dashboard</a>
            <a href="cavalli.php">🐴 Cavalli</a>
            <a href="proprietari.php">👤 Proprietari</a>
            <a href="scadenze.php">📅 Scadenze</a>
        </nav>
    </header>

    <main class="container">
        <!-- Statistiche -->
        <div class="grid-3" style="margin-bottom: 2rem;">
            <div class="stat-box">
                <div class="numero"><?= $totCavalli ?></div>
                <div class="etichetta">Cavalli in Scuderia</div>
            </div>
            <div class="stat-box">
                <div class="numero"><?= $totProprietari ?></div>
                <div class="etichetta">Proprietari</div>
            </div>
            <div class="stat-box">
                <div class="numero" style="color: #c33;"><?= $scadenzeUrgenti ?></div>
                <div class="etichetta">Scadenze Urgenti</div>
            </div>
        </div>

        <!-- Scadenze Imminenti -->
        <div class="card">
            <h2>📅 Prossime Scadenze</h2>
            <?php if (empty($scadenze)): ?>
                <p style="color: #666;">Nessuna scadenza imminente. Tutto in regola! 🎉</p>
            <?php else: ?>
                <table class="tabella">
                    <thead>
                        <tr>
                            <th>Cavallo</th>
                            <th>Tipo</th>
                            <th>Descrizione</th>
                            <th>Data</th>
                            <th>Mancano</th>
                            <th>Stato</th>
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
                            <td><?= $s['stato'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>