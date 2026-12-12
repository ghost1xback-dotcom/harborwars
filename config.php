<?php
/**
 * Harbor Wars 3D — Configuration & Game Constants
 * PHP 8.x+ required.
 */

// Gemini API key for AI Nation chatbots, the AI Manager advisor and the AI Nation strategist brain.
// Precedence: GEMINI_API_KEY environment variable -> the literal key below.
// If both are empty, every Gemini chatbot automatically falls back to the built-in deterministic AI.
if (!defined('HW_GEMINI_API_KEY')) {
    $envKey = getenv('GEMINI_API_KEY');
    define('HW_GEMINI_API_KEY', $envKey !== false && trim($envKey) !== '' ? trim($envKey) : 'AQ.Ab8RN6JUA81NN7AGoTl9YwPDivK0T2fwxwwrpKsjOC7heVE_VA');
}
// Optional Gemini model override via GEMINI_MODEL env (default model is set in includes/hw_gemini.php).
if (!defined('HW_GEMINI_MODEL_OVERRIDE')) {
    $envModel = getenv('GEMINI_MODEL');
    define('HW_GEMINI_MODEL_OVERRIDE', $envModel !== false && trim($envModel) !== '' ? trim($envModel) : '');
}

// Persistent JSON state storage (file-locked for safe concurrent multiplayer requests)
define('HW_DATA_DIR', __DIR__ . '/data');
define('HW_DB_PATH', HW_DATA_DIR . '/harbor_wars_state.json');
define('HW_LOCK_PATH', HW_DATA_DIR . '/harbor_wars_state.lock');

// World & Simulation Constants (must match game.html client)
define('HW_GW', 200);
define('HW_GH', 200);
define('HW_TS', 4);
define('HW_BT', 10);
define('HW_TERRITORY_R', 22);
define('HW_LAUNCH_RANGE', 320);
define('HW_AD_RANGE', 55);
define('HW_BUILD_SECS', 60);
define('HW_SHIP_SAIL', 4.5);
define('HW_SHIP_GUARD_R', 1.2);
define('HW_SHIP_AMMO_MAX', 48);
define('HW_SHIP_RELOAD', 5.4);
define('HW_SHIP_GAP', 0.26);
define('HW_SHIP_CASSETTE', 4);
define('HW_MINI_DODGE_CHANCE', 0.35);
define('HW_SHIP_UPKEEP', 3);
define('HW_FERRY_COST', 1800);
define('HW_FERRY_BUILD_SECS', 24);
define('HW_FERRY_SAIL', 5.2);
define('HW_FERRY_CAP', 8);
define('HW_FERRY_UPKEEP', 0.8);
define('HW_MISSILE_SPD', 26);
define('HW_MINI_SPD', 34);
define('HW_AD_RELOAD', 4);
define('HW_AD_SALVO_MAX', 4);
define('HW_AD_SHOT_GAP', 0.6);
define('HW_AD_PKILL', 0.55);
define('HW_AD_DETECT_MULT', 1.35);
define('HW_AD_SPEED', 72.0);
define('HW_SHIP_AD_RANGE', 60);
define('HW_MAG_RELOAD', 20);
define('HW_SUPER_LV', 6);
define('HW_SUPER_BARRELS', 6);
define('HW_SUPER_COST', 7000);
define('HW_SUPER_RELOAD', 25);
define('HW_NUKE_COST', 83333);
define('HW_NUKE_BUILD', 59);
define('HW_AUTO_MISSILE_COST', 60);
define('HW_AUTO_MISSILE_GAP', 0.8);
// MIRV upgrade missile (multi-warhead salvo used by high-level launchers).
// This constant was referenced by the AI strategy code but never defined, which made PHP 8
// throw a fatal Error mid-tick whenever the AI attempted a MIRV strike (server 500 -> client
// showed "Could not reach server / Reconnecting"). Defined here at 4x a standard missile.
define('HW_MIRV_COST', 240);
define('HW_MIG_WINDOW', 60);
define('HW_CRISIS_MIN', 240);
define('HW_ROAD_MAX_M', 360);
define('HW_ROAD_M', 1.5);
define('HW_BRIDGE_M', 5);
define('HW_AI_MAX', 3);
define('HW_ALLY_MAX', 8);
define('HW_WORKER_VALUE', 10);
define('HW_INV_WORKERS', 3);
define('HW_INV_MAX_INVESTORS', 4);
define('HW_TANK_COST', 60);
define('HW_TANK_BUILD_SECS', 30);
define('HW_TANK_UPKEEP', 0.01);
define('HW_TANK_SHOT_COST', 2);
define('HW_TANK_COOLDOWN', 3.0);
define('HW_TANK_RANGE', 10.0);
define('HW_TANK_STANDOFF', 9.4);
define('HW_TANK_DETECT', 56.0);
define('HW_TANK_SPEED', 6.9);
define('HW_TANK_PATROL_SPEED', 4.4);
define('HW_TANK_ACCEL', 5.4);
define('HW_TANK_DECEL', 8.4);
define('HW_TANK_TURN_RATE', 2.35);
define('HW_TANK_GUARD_AREA_R', 13.0);
define('HW_TANK_RAD', 1.05);
define('HW_TANK_RECOIL_DIST', 2.0);
define('HW_TANK_RECOIL_BACK_T', 0.38);
define('HW_TANK_RECOIL_RET_T', 0.44);
define('HW_TANK_SHELL_SPD', 18.0);
define('HW_MT_RANGE', 45.0);
define('HW_MT_RANGE_GROWTH', 0.14);
define('HW_MT_CLOSE_RANGE', 25.0);
define('HW_MT_MISSILE_MAG', 12);
define('HW_MT_MISSILE_ROF', 1.5);
define('HW_MT_MISSILE_RELOAD', 45.0);
define('HW_MT_BULLET_MAG', 5000);
define('HW_MT_BULLET_ROF', 50.0);
define('HW_MT_BULLET_RELOAD', 30.0);
define('HW_TANK_MAX_HP', 300.0);
define('HW_MT_WARSHIP_HITS', 7);
define('HW_MT_CLUSTER_RAD', 9.0);

define('HW_BUILDER_LAND_SPD', 5.2);
define('HW_BUILDER_WATER_SPD', 3.4);
define('HW_BUILDER_SEP_R', 1.15);
define('HW_BUILDER_ARRIVE_BUF', 3.2);
define('HW_BUILDER_SLOT_TOL', 0.55);

$GLOBALS['HW_MODEL_RAD'] = [
    'city' => 2.2,
    'factory' => 2.0,
    'tankFactory' => 2.2,
    'dock' => 2.4,
    'launcher' => 1.6,
    'ad' => 1.5,
    'mt' => 1.9,
    'farm' => 2.3,
    'fishery' => 2.0,
    'flag' => 1.3,
];

$GLOBALS['HW_TYPES'] = [
    'ad'          => ['n' => 'Air Defence',  'c' => 225, 'u' => 0.6, 'w' => 1, 'lv' => 5, 'bt' => 10, 'rad' => 2.2],
    'mt'          => ['n' => 'Missile Turret', 'c' => 2333, 'u' => 0.9, 'w' => 2, 'lv' => 5, 'bt' => 14, 'rad' => 2.3],
    'launcher'    => ['n' => 'Launcher',     'c' => 340, 'u' => 0.8, 'w' => 1, 'lv' => 6, 'bt' => 25, 'rad' => 2.0],
    'dock'        => ['n' => 'Dock',         'c' => 270, 'u' => 0,   'w' => 2, 'lv' => 5, 'bt' => 10, 'rad' => 3.5],
    'city'        => ['n' => 'City',         'c' => 180, 'u' => 0,   'w' => 4, 'lv' => 5, 'bt' => 10, 'rad' => 2.7],
    'factory'     => ['n' => 'Factory',      'c' => 225, 'u' => 0,   'w' => 3, 'lv' => 5, 'bt' => 10, 'rad' => 2.5],
    'farm'        => ['n' => 'Farmland',     'c' => 200, 'u' => 0,   'w' => 2, 'lv' => 5, 'bt' => 10, 'rad' => 3.0],
    'fishery'     => ['n' => 'Fishery',      'c' => 250, 'u' => 0,   'w' => 2, 'lv' => 5, 'bt' => 10, 'rad' => 2.6],
    'tankFactory' => ['n' => 'Tank Factory', 'c' => 260, 'u' => 0,   'w' => 3, 'lv' => 5, 'bt' => 12, 'rad' => 2.6],
    'flag'        => ['n' => 'Nation Flag',  'c' => 120, 'u' => 0,   'w' => 1, 'lv' => 5, 'bt' => 5,  'rad' => 1.5],
];

$GLOBALS['AI_NAMES'] = [
    'Saltmere', 'Ironquay', 'Port Vireo', 'Driftmark',
    'Cape Lantern', 'Grey Harbour', 'Windrose', 'Moorlow',
];

$GLOBALS['AI_ARCHETYPES'] = [
    ['id' => 'balanced',      'label' => 'Balanced',        'aggression' => 0.45, 'economy' => 0.65, 'defense' => 0.65, 'diplomacy' => 0.65, 'expansion' => 0.60, 'tech' => 0.55, 'reserveRatio' => 0.25],
    ['id' => 'hawk',          'label' => 'Aggressive Hawk', 'aggression' => 0.85, 'economy' => 0.45, 'defense' => 0.45, 'diplomacy' => 0.30, 'expansion' => 0.55, 'tech' => 0.65, 'reserveRatio' => 0.12],
    ['id' => 'turtle',        'label' => 'Fortress',        'aggression' => 0.25, 'economy' => 0.60, 'defense' => 0.90, 'diplomacy' => 0.70, 'expansion' => 0.45, 'tech' => 0.60, 'reserveRatio' => 0.35],
    ['id' => 'industrialist', 'label' => 'Industrialist',   'aggression' => 0.30, 'economy' => 0.90, 'defense' => 0.55, 'diplomacy' => 0.75, 'expansion' => 0.75, 'tech' => 0.80, 'reserveRatio' => 0.30],
    ['id' => 'diplomat',      'label' => 'Diplomat',        'aggression' => 0.20, 'economy' => 0.70, 'defense' => 0.60, 'diplomacy' => 0.92, 'expansion' => 0.50, 'tech' => 0.60, 'reserveRatio' => 0.32],
    ['id' => 'opportunist',   'label' => 'Opportunist',     'aggression' => 0.70, 'economy' => 0.60, 'defense' => 0.50, 'diplomacy' => 0.45, 'expansion' => 0.70, 'tech' => 0.55, 'reserveRatio' => 0.18],
];

$GLOBALS['AI_PERSONAS'] = array_map(static fn($a) => $a['id'], $GLOBALS['AI_ARCHETYPES']);
