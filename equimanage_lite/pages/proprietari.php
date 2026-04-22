<?php
require_once '../includes/functions.php';

// Salva proprietario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dati = [$_POST['nome'], $_POST['cognome'], $_POST['telefono'], $_POST['email'], $_POST['indirizzo'], $_POST['note']];
    if (!empty($_POST['id'])) {
        $pdo->prepare("UPDATE proprietari SET nome=?, cognome=?, telefono=?, email=?, indirizzo=?, note=? WHERE id=?")
            ->execute([...$dati, $_POST['id']]);
    } else {
        $pdo->prepare("INSERT INTO proprietari (nome, cognome, telefono, email, indirizzo, note) VALUES (?,?,?,?,?,?)")
            ->execute($dati);
    }
    header('Location: proprietari.php?msg=salvato');
    exit;
}

// Elimina
if (isset($_GET['elimina'])) {
    $pdo->prepare("DELETE FROM proprietari WHERE id = ?")->execute([(int)$_GET['elimina']]);
    header('Location: proprietari.php?msg=eliminato');
    exit;
}

$proprietari = $pdo->query("SELECT * FROM proprietari ORDER BY cognome, nome")->fetchAll();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Proprietari - EquiManage Lite</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header class="header">
        <h1>EquiManage Lite</h1>
        <nav class="nav">
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="cavalli.php">🐴 Cavalli</a>
            <a href="proprietari.php" class="attivo">👤 Proprietari</a>
            <a href="scadenze.php">📅 Scadenze</a>
        </nav>
    </header>

    <main class="container">
        <h2 style="color: var(--colore-primario); margin-bottom: 1rem;">👤 Proprietari</h2>
        
        <?php if (isset($_GET['msg'])): ?>
            <div class="messaggio messaggio-successo">Operazione completata!</div>
        <?php endif; ?>

        <!-- Form -->
        <div class="card" style="margin-bottom: 2rem;">
            <h3><?= isset($_GET['modifica']) ? '✏️ Modifica' : '➕ Nuovo Proprietario' ?></h3>
            <form method="POST">
                <?php 
                $pEdit = null;
                if (isset($_GET['modifica'])) {
                    $stmt = $pdo->prepare("SELECT * FROM proprietari WHERE id = ?");
                    $stmt->execute([(int)$_GET['modifica']]);
                    $pEdit = $stmt->fetch();
                }
                ?>
                <input type="hidden" name="id" value="<?= $pEdit['id'] ?? '' ?>">
                <div class="form-riga">
                    <div class="form-gruppo">
                        <label>Nome *</label>
                        <input type="text" name="nome" required value="<?= htmlspecialchars($pEdit['nome'] ?? '') ?>">
                    </div>
                    <div class="form-gruppo">
                        <label>Cognome *</label>
                        <input type="text" name="cognome" required value="<?= htmlspecialchars($pEdit['cognome'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-riga">
                    <div class="form-gruppo">
                        <label>Telefono</label>
                        <input type="tel" name="telefono" value="<?= htmlspecialchars($pEdit['telefono'] ?? '') ?>">
                    </div>
                    <div class="form-gruppo">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($pEdit['email'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-gruppo">
                    <label>Indirizzo</label>
                    <textarea name="indirizzo" rows="2"><?= htmlspecialchars($pEdit['indirizzo'] ?? '') ?></textarea>
                </div>
                <div class="form-gruppo">
                    <label>Note</label>
                    <textarea name="note" rows="2"><?= htmlspecialchars($pEdit['note'] ?? '') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primario">💾 Salva</button>
                <?php if ($pEdit): ?>
                    <a href="proprietari.php" class="btn btn-secondario">Annulla</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Lista -->
        <div class="card">
            <table class="tabella">
                <thead>
                    <tr>
                        <th>Cognome e Nome</th>
                        <th>Telefono</th>
                        <th>Email</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proprietari as $p): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($p['cognome'] . ' ' . $p['nome']) ?></strong></td>
                        <td><?= htmlspecialchars($p['telefono'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($p['email'] ?? '-') ?></td>
                        <td>
                            <a href="?modifica=<?= $p['id'] ?>" class="btn btn-secondario" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;">✏️</a>
                            <a href="?elimina=<?= $p['id'] ?>" class="btn btn-pericolo" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;" onclick="return confirm('Eliminare?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>