<?php
// ============================================================
// EquiManage Lite - Funzioni di Supporto
// ============================================================

require_once 'db.php';

/**
 * Calcola i giorni mancanti alla scadenza
 */
function giorniMancanti(string $dataProssimo): int {
    $oggi = new DateTime();
    $prossimo = new DateTime($dataProssimo);
    $diff = $oggi->diff($prossimo);
    return ($diff->invert === 1) ? -$diff->days : $diff->days;
}

/**
 * Restituisce una classe CSS in base ai giorni mancanti
 */
function classeScadenza(int $giorni): string {
    if ($giorni < 0) return 'scaduta';
    if ($giorni <= 7) return 'urgente';
    if ($giorni <= 30) return 'prossima';
    return 'ok';
}

/**
 * Etichetta leggibile per la scadenza
 */
function etichettaScadenza(int $giorni): string {
    if ($giorni < 0) return 'Scaduta da ' . abs($giorni) . ' gg';
    if ($giorni === 0) return 'Oggi!';
    if ($giorni === 1) return 'Domani';
    return 'Mancano ' . $giorni . ' gg';
}

/**
 * Recupera tutti i cavalli con i relativi proprietari
 */
function getCavalli(PDO $pdo): array {
    $sql = "SELECT c.*, GROUP_CONCAT(CONCAT(p.nome, ' ', p.cognome) SEPARATOR ', ') AS proprietari
            FROM cavalli c
            LEFT JOIN cavalli_proprietari cp ON c.id = cp.cavallo_id
            LEFT JOIN proprietari p ON cp.proprietario_id = p.id
            GROUP BY c.id
            ORDER BY c.nome";
    return $pdo->query($sql)->fetchAll();
}

/**
 * Recupera le scadenze imminenti (prossimi 30 giorni o già scadute)
 */
function getScadenzeImminenti(PDO $pdo): array {
    $sql = "SELECT s.*, c.nome AS cavallo_nome
            FROM scadenze s
            JOIN cavalli c ON s.cavallo_id = c.id
            WHERE s.data_prossimo <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
              AND s.stato != 'Completata'
            ORDER BY s.data_prossimo ASC";
    return $pdo->query($sql)->fetchAll();
}

/**
 * Calcola l'età del cavallo in anni e mesi
 */
function calcolaEta(string $dataNascita): string {
    $nascita = new DateTime($dataNascita);
    $oggi = new DateTime();
    $diff = $oggi->diff($nascita);
    $anni = $diff->y;
    $mesi = $diff->m;
    
    if ($anni > 0 && $mesi > 0) return "$anni anni e $mesi mesi";
    if ($anni > 0) return "$anni anni";
    return "$mesi mesi";
}
?>