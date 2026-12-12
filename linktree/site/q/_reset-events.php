<?php
declare(strict_types=1);

/**
 * ARQUIVO TEMPORÁRIO — apagar do repositório logo depois do uso.
 *
 * Arquiva o log anônimo do mês (events-AAAA-MM.jsonl) como .bak, zera a
 * contagem e devolve um resumo dos eventos/tags registrados até agora.
 *
 * Uso: POST /q/_reset-events.php com o campo "token".
 * Só aceita POST e o token é comparado com hash_equals.
 */

const RESET_TOKEN = '86aed2902ceecc4e4a3d17899112a2869857fab7b8c28f19';
const EVENTS_DIR = __DIR__ . '/../../data';

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'POST only']);
    exit;
}

$token = (string) ($_POST['token'] ?? '');
if (!hash_equals(RESET_TOKEN, $token)) {
    http_response_code(403);
    echo json_encode(['error' => 'forbidden']);
    exit;
}

$files = glob(EVENTS_DIR . '/events-*.jsonl') ?: [];
$report = [
    'arquivados' => [],
    'eventos' => [],
    'tags' => [],
];

foreach ($files as $file) {
    $lines = @file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];

    foreach ($lines as $line) {
        $row = json_decode($line, true);
        if (!is_array($row)) {
            continue;
        }
        $event = (string) ($row['event'] ?? '?');
        $report['eventos'][$event] = ($report['eventos'][$event] ?? 0) + 1;
        if (isset($row['tag']) && $row['tag'] !== '') {
            $tag = (string) $row['tag'];
            $report['tags'][$tag] = ($report['tags'][$tag] ?? 0) + 1;
        }
    }

    $dest = $file . '.bak-' . gmdate('Ymd-His');
    $ok = @rename($file, $dest);
    if (!$ok) {
        $ok = @file_put_contents($file, '', LOCK_EX) !== false;
        $dest = $file;
    }
    $report['arquivados'][] = [
        'de' => basename($file),
        'para' => basename($dest),
        'ok' => (bool) $ok,
    ];
}

arsort($report['eventos']);
arsort($report['tags']);
echo json_encode($report, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

/* Depois de responder, some com o próprio arquivo. */
@unlink(__FILE__);
