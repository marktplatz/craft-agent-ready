# Served endpoints

Every endpoint below is dynamic. None of them write static files to your webroot — Craft routes requests directly to the plugin.

| Path | Content-Type | Toggle |
|---|---|---|
| `/robots.txt` | `text/plain` | Discoverability → robots.txt |
| `/llms.txt` | `text/plain` | Content → llms.txt |
| `/llms-full.txt` | `text/plain` | Content → llms-full.txt |
| `/{entry-uri}.md` | `text/markdown` | Content → .md URL fallback |
| `/.well-known/api-catalog` | `application/linkset+json` | Capabilities → API Catalog |
| `/.well-known/mcp.json` | `application/json` | Capabilities → MCP |
| `/.well-known/mcp/server-card.json` | `application/json` | Capabilities → MCP |
| `/.well-known/agent-skills/index.json` | `application/json` | Capabilities → Agent Skills |
| `/.well-known/agent-skills/{handle}.json` | `application/json` | Capabilities → Agent Skills |
| `/.well-known/oauth-authorization-server` | `application/json` or 302 | Capabilities → OAuth |
| `/.well-known/oauth-protected-resource` | `application/json` or 302 | Capabilities → OAuth |
| `/.well-known/http-message-signatures-directory` | `application/jwk-set+json` | Bot Access → Web Bot Auth |
| `/auth.md` | `text/markdown` | Capabilities → auth.md |

Additionally, every HTML response carries:

- `Link:` headers pointing to the enabled `/.well-known/*` resources (RFC 8288).
- `Vary: Accept` and a Markdown body when the request includes `Accept: text/markdown` (if Markdown negotiation is enabled).
