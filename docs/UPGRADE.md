# Upgrade and acceptance checks

The archive excludes the original .env and .env.txt and removes the real key from .env.example. Revoke the exposed Gemini key. Keep the original local APP_KEY only if needed for existing encrypted data; use a fresh production key.

For an existing Docker project, back up files and database first, copy upgraded source files into the same project directory, preserve your local .env, add TAVILY_API_KEY, and run `docker compose up -d --build`. Do not delete volumes. For a fresh project copy .env.example to .env and configure both keys first.

## Manual acceptance checklist (not executed here)
- Register/login; create a business from name/city and another from a real listing or uploaded menu.
- Enable live search and verify actual Tavily results and source URLs. Confirm blocked social links display a manual input warning.
- Select a business identity source, confirm relevant sources, reject unrelated branch facts, resolve conflicting phone and hours, omit unknown prices.
- Generate with Gemini (not template fallback), edit, regenerate a section, save, publish, and open the published URL without authentication.
- Verify database and upload persistence after restart; deploy to public HTTPS and test externally.
- Record a five-minute video for two real businesses with permission or clear unofficial demo labels. Verify GitHub has no secrets.

## Verification limits
Standalone PHP tests and syntax checks are local only. No Composer dependencies or live MySQL/Docker/provider credentials were available in the editing environment. The Laravel feature suite and live provider calls are not verified. Search snippets may be incomplete; Google listing links are search hints rather than a direct Places API integration. Identity selection is source-based with manual fact review. AI content remains constrained to verified facts and predefined headings. Background jobs are not implemented. This is an upgrade, not certification of full assignment compliance.
