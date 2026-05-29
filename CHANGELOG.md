# Release Notes for Agent Ready

All notable changes to this plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 1.0.0 - 2026-05-29

### Added
- Initial release.
- Dynamic `/robots.txt` with AI-bot rules and Content-Signal directives.
- Editable AI-bot table: add, remove, and reorder user-agents (not just toggle a fixed list), so new crawlers can be covered at any time.
- `/llms.txt` and `/llms-full.txt` generation from configurable Craft sections.
- `Accept: text/markdown` content negotiation and `/{slug}.md` URL fallback.
- `Link:` response-header injection on HTML pages.
- `/.well-known/api-catalog` (RFC 9727) endpoint.
- `/.well-known/mcp.json` and `/.well-known/mcp/server-card.json` (MCP Server Card).
- `/.well-known/agent-skills/index.json` and per-skill endpoints.
- `/.well-known/oauth-authorization-server` and `/.well-known/oauth-protected-resource` discovery.
- `/.well-known/http-message-signatures-directory` (Web Bot Auth) endpoint.
- `/auth.md` documentation endpoint.
- Commerce stubs (x402, ACP, UCP, MPP) behind feature toggles.
- Control-panel dashboard with score ring, dimension breakdown, inline toggles, and re-check button.
- Console commands `agent-ready/check` and `agent-ready/llms/refresh`.
- Full internationalization: all control-panel and console strings run through Craft's `t()` API, with a complete German translation (`src/translations/de`). The UI follows each user's preferred control-panel language.

### Fixed
- The AI-bot list's add and delete actions did not work (the button only flashed). Replaced Craft's editable-table widget with a self-contained table so adding, deleting, and reordering bots work reliably.
- URL settings (MCP endpoint, sitemap URL) used Craft/Yii's strict URL validator, which rejected hosts without a TLD such as `localhost` and internal hostnames, making settings impossible to save in those environments. Now validated leniently with `FILTER_VALIDATE_URL`.
- The OAuth authorization-server and protected-resource fields were URL-validated even though they intentionally accept either a URL or a raw JSON document, blocking valid JSON input.
