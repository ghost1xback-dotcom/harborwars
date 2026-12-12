<?php
// Harbor Wars 3D - PHP Front Controller & API Router

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/hw_world.php';
require_once __DIR__ . '/includes/hw_helpers.php';
require_once __DIR__ . '/includes/hw_units.php';
require_once __DIR__ . '/includes/hw_tick.php';
require_once __DIR__ . '/includes/hw_api.php';
require_once __DIR__ . '/includes/hw_gemini.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$apiParam = isset($_GET['api']) ? (string)$_GET['api'] : '';

$isAiManager = ($apiParam === 'ai_manager') || (substr($uriPath, -15) === '/api/ai/manager');
$isAiDiplomacy = ($apiParam === 'ai_diplomacy') || (substr($uriPath, -17) === '/api/ai/diplomacy');
$isAiNationBrain = ($apiParam === 'ai_nation_brain') || (substr($uriPath, -20) === '/api/ai/nation_brain');
$isMainApi = ($apiParam === '1' || $apiParam === 'true');

/**
 * Pure-read actions: they never mutate the persistent state, so if the global state lock is
 * momentarily busy (another request is running a simulation tick), we serve them from the last
 * committed snapshot instead of queueing behind it. This is what kills the
 * "Reconnecting… → Connected → Reconnecting…" loop: polling traffic can never pile up.
 * Writes (build, commands, chat sends, AI calls…) always take the lock and stay strictly ordered.
 */
const HW_READONLY_ACTIONS = [
    'state', 'chat_poll', 'chat_history', 'world_chat_poll', 'presencePing',
    'roomChat', 'roomStatus', 'invState', 'invQuote',
    'roomList', 'roomHistory', 'playerSearch', 'profileView', 'friendList',
];

if ($method === 'POST' && ($isMainApi || $isAiManager || $isAiDiplomacy || $isAiNationBrain)) {
    @set_time_limit(120);
    @ini_set('display_errors', '0');
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');

    $raw = file_get_contents('php://input');
    $body = [];
    if (is_string($raw) && $raw !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) $body = $decoded;
    }
    if (empty($body) && !empty($_POST) && is_array($_POST)) {
        $body = $_POST;
    }

    try {
        if ($isAiManager) {
            $result = hw_with_lock(static function () use ($body) {
                return hw_handle_ai_manager($body);
            });
        } elseif ($isAiDiplomacy) {
            $result = hw_with_lock(static function () use ($body) {
                return hw_handle_ai_diplomacy($body);
            });
        } elseif ($isAiNationBrain) {
            // The nation brain manages its OWN two-phase locking (snapshot -> HTTP call outside
            // the lock -> validate+apply). It must NOT be wrapped in hw_with_lock here, or the
            // Gemini HTTP round-trip would freeze all other players' traffic again.
            $result = hw_handle_ai_nation_brain($body);
        } elseif (in_array((string)($body['a'] ?? ''), HW_READONLY_ACTIONS, true)) {
            // Hot polling path: wait at most 150 ms for the state lock, then answer from the
            // committed snapshot (read-only: no tick, no save, no state mutation).
            $result = hw_try_lock_or_stale(
                static function () use ($body) {
                    return hw_handle_api($body);
                },
                static function () use ($body) {
                    return hw_handle_api($body, true);
                },
                150.0
            );
        } else {
            $result = hw_with_lock(static function () use ($body) {
                return hw_handle_api($body);
            });
        }
        $json = json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR);
        if ($json === false) {
            $json = json_encode(['err' => 'json_encode_failed', 'now' => microtime(true)]);
        }
        echo $json;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'err' => 'server_error',
            'detail' => $e->getMessage(),
            'now' => microtime(true),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    exit;
}

if (isset($_GET['health']) && $_GET['health'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'engine' => 'php', 'now' => microtime(true)]);
    exit;
}

// Serve the normal HTML game client
$htmlPath = __DIR__ . '/game.html';
if (!is_file($htmlPath)) {
    http_response_code(404);
    echo 'game.html not found';
    exit;
}

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');
readfile($htmlPath);
