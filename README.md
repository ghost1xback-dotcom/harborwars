# Harbor Wars 3D (PHP + HTML)

Pure PHP 8.x + HTML/JS/CSS port of Harbor Wars 3D with full feature parity (no Node.js, React, Vite, or TypeScript required).

## Gemini AI Chatbots (new in this build)
The game now ships **three Gemini-powered chatbot systems** (model `gemini-2.5-flash`, key is
pre-configured in `config.php`; override it with the `GEMINI_API_KEY` env var, or the model with
`GEMINI_MODEL`):

1. **AI Nation chatbots — talk with any AI nation directly in chat.**
   Open the chat panel and message an AI nation (PM), or `@mention` it in the world/alliance chat.
   Every conversation has **multi-turn memory per player** (stored server-side, last 16 turns),
   and replies are grounded in the nation's live match state, persona (Balanced / Hawk /
   Fortress / Industrialist / Diplomat / Opportunist) and current relations.
   Truce & alliance outcomes stay **server-authoritative** (persona thresholds), no matter what
   the chatbot says. If Gemini is unreachable, a deterministic diplomat replies instead — chat
   never breaks.
2. **AI Nation strategist brain — chatbots actually CONTROL their nations.**
   While a match is open, the client nudges `?api=ai_nation_brain` every 30 s. The brain runs
   one Gemini strategy round per due AI nation and decides:
   - a grand-strategy **focus** (economy / defense / military / expansion / diplomacy) that
     biases the simulation AI for the next minute,
   - up to **2 validated build orders** (budget + construction-site limits enforced),
   - a **missile strike** (light = 1, heavy = up to 3 — only against hostile nations, never
     through an active truce, only while launchers are ready),
   - an optional **in-character strategy announcement** posted in the world chat.
   The Gemini HTTP call happens **outside the state lock** (two-phase snapshot → call →
   validate+apply), so it can never freeze polling for other players.
3. **AI Manager advisor — now a real chatbot with memory.**
   Ask follow-up questions in the AI Manager panel ("what did I just ask you?"); it remembers
   the conversation (last 16 turns) and can execute validated build orders or prepare attack
   proposals exactly as before.

All three systems validate and clamp every AI decision server-side (gold, building types,
targets, truces, permissions) and fall back to the built-in deterministic AI automatically.

## Requirements
- **PHP 8.0+** (with `json` and `spl` enabled by default; `curl` extension optional for live Gemini AI Manager & Diplomacy, otherwise deterministic fallbacks are used automatically).
- Writable `data/` directory for file-locked (`flock`) JSON match persistence (`data/harbor_wars_state.json`).

## Quick Start (Local Development)
```bash
php -S 0.0.0.0:8000
```
Open `http://localhost:8000` in your browser.

> **Important — avoid "Reconnecting… / Could not reach server" loops:** PHP's built-in server
> processes **one request at a time** unless you raise the worker count. The game polls the
> server continuously (state + chat + presence), so run it with workers:
> ```bash
> PHP_CLI_SERVER_WORKERS=8 php -S 0.0.0.0:8000        # Linux / macOS
> ```
> On Windows the worker setting is ignored — prefer **XAMPP (Apache)**, which serves requests
> concurrently. `open_in_edge.py` already sets the env var for you when it starts a PHP server.

## Connection stability (what this build fixes)
- **Read-only fast path:** every poll (`state`, chat, presence, room list) is served within
  ~150 ms from the last committed snapshot when the global state lock is busy, instead of
  queueing behind a running simulation tick. Only real commands take the lock.
- **Bounded simulation ticks:** each tick advances at most 1.5 s of game time per request and
  catches up gradually, so a stall can never produce a 15-second mega-tick that freezes all
  polling (the root cause of the Reconnecting ↔ Connected flapping).
- **Idempotent commands:** retried commands carry a request id (`rid`); the server runs each
  id once, so a lost reply can never double-charge gold or double-fire a missile.
- **Calmer client:** the connection pill only shows "Reconnecting…" after several seconds of
  sustained failure, and returns to "Connected" after two consecutive good replies.
- **Short AI timeouts:** nation-chat & AI Manager Gemini calls are capped at 6 s and the nation
  brain at 10 s (run outside the state lock); any slow or failed AI call falls back to the
  deterministic advisor instead of stalling the server. AI chat rates are limited by a
  rolling 60 s window that resets automatically (the old counter never reset, which could
  silence the chatbots permanently).
- **MIRV cost constant fixed:** the AI strategy code referenced an undefined `HW_MIRV_COST`,
  which made PHP 8 throw a fatal Error mid-tick whenever the AI attempted a MIRV strike
  (HTTP 500 → "Could not reach server"). It is now defined in `config.php`.
- **AI mention crash fixed:** the `ai_chat` path referenced an undefined quips table
  (`array_rand(null)` → TypeError → 500) whenever a player @mentioned an AI nation in chat.

## Apache / Nginx / Shared Hosting (XAMPP, InfinityFree, etc.)
1. Upload the contents of this folder to your web root (e.g., `htdocs/` or `public_html/`).
2. Ensure `data/` is writable by the web server user (`chmod 755 data` or `775 data`).
3. Included `.htaccess` protects `config.php` and `data/` on Apache servers.
4. *(Optional)* Gemini is pre-configured in `config.php` (`HW_GEMINI_API_KEY`). To use your own
   key instead, set the `GEMINI_API_KEY` environment variable — it always wins over the
   literal key. Without a working key the built-in deterministic AI takes over automatically.

## File Structure
- `index.php` — Front controller & JSON API router (`?api=1`, `?api=ai_manager`, `?api=ai_diplomacy`, `?api=ai_nation_brain`)
- `game.html` — 3D Three.js HTML/JS/CSS game client
- `config.php` — Game constants, building definitions, AI archetypes, and paths
- `includes/hw_world.php` — Procedural 200x200 terrain/river generator and A* land/water pathfinding
- `includes/hw_helpers.php` — Persistence (`flock`), room/lobby management, territory, ships, missiles/AD, and smart roads
- `includes/hw_units.php` — Tank navigation/combat, builder crews, and multi-step attack planner
- `includes/hw_tick.php` — Full match simulation tick (`hw_tick_match`)
- `includes/hw_api.php` — API command handlers and state/lobby payload builders
- `includes/hw_gemini.php` — Gemini nation chatbots, AI nation strategist brain & AI Manager advisor (multi-turn memory, deterministic fallbacks)
- `data/` — Match state persistence directory
