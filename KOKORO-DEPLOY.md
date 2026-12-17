# Kokoro integration — incremental patch

Backup database and source, test on staging first. No production database included or modified. Copy only patch files to project root. Existing Google path remains when Kokoro disabled. Set in existing .env (do not overwrite):

KOKORO_ENABLED=true
KOKORO_BASE_URL=http://127.0.0.1:8880/v1
KOKORO_TIMEOUT=8
GOOGLE_TTS_ENABLED=false

Run php artisan migrate --pretend, inspect SQL, then php artisan migrate --force during maintenance window. Run php artisan config:clear, php artisan view:clear, php artisan config:cache. Check route cache if used (route:clear then route:cache if supported). Check storage link and permissions. Restart persistent workers if used.

Test old avatar automatic gender, new avatar voice and preview, optional scenario speed, opening audio via replay, send/replay/mute, completed sessions, grading and old scores. Existing saved audio remains unchanged. TTS runs synchronously with 8s cap to preserve existing request budget; fallback browser on failure. Audio reuse for existing message only; global caching and asynchronous generation intentionally deferred to avoid cross-user audio sharing and changing session contract. Existing public storage audio access is unchanged, not private access control. Preview deletes temporary file after read. Browser fallback voice gender depends on OS.

Rollback: disable KOKORO_ENABLED and clear/rebuild config cache. For code rollback restore previous source files from backup/Git; additive columns can remain safely. If removing columns is necessary, backup first and roll back ONLY this migration (verify batch/path); new voice settings will be lost. Never run migrate:fresh/reset/refresh. No runtime or database test performed in sandbox.
