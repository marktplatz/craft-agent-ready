# Agent Ready for Craft CMS

<p align="center">
  <img src="docs/banner.png" alt="Agent Ready for Craft CMS" width="520">
</p>

> Make your Craft site agent-ready for AI crawlers, MCP clients, and autonomous agents — and pass [Cloudflare's Agent Readiness Score](https://isitagentready.com) with a single plugin.

Most websites today are invisible to AI agents. According to Cloudflare, only 4 % of sites declare AI usage preferences in `robots.txt`, and fewer than 15 sites worldwide ship an MCP Server Card. **Agent Ready** closes that gap for Craft sites in one install.

## What it does

Agent Ready ships dynamic endpoints, response headers, and a control-panel dashboard that cover every check on isitagentready.com:

| Dimension | What you get |
|---|---|
| **Discoverability** | Dynamic `/robots.txt` with AI-bot rules and sitemap pointer, RFC 8288 `Link:` response headers on every HTML page. |
| **Content** | `/llms.txt`, `/llms-full.txt`, `Accept: text/markdown` content negotiation, `/{slug}.md` URL fallback. |
| **Bot Access Control** | `Content-Signal` directives in `robots.txt`, per-bot allow/disallow rules, Web Bot Auth public-key directory at `/.well-known/http-message-signatures-directory`. |
| **Capabilities** | `/.well-known/api-catalog` (RFC 9727), MCP Server Card, Agent Skills index, OAuth discovery (RFC 8414/9728), `auth.md`. |
| **Commerce** *(optional)* | Toggles for x402, ACP, UCP, MPP. |

## Dashboard

After install, a new **Agent Ready** section appears in the Craft control panel. You get:

- A **Score Ring (0–100)** that mirrors Cloudflare's scoring approximately, computed locally.
- A **breakdown card per dimension**, with inline toggles to enable each check on the spot.
- **Quick Wins** — sorted suggestions for the highest-impact next steps.
- A **Re-Check** button that runs all endpoints fresh, and a **Verify on isitagentready.com** button for the authoritative result.

## Languages

The control panel and console output are fully translatable through Craft's
translation system. Shipped languages:

- **English** (source)
- **German** (`de`)

The UI automatically follows each user's preferred control-panel language.
Additional languages can be added by dropping a `src/translations/<locale>/agent-ready.php`
file — contributions welcome.

## Requirements

- Craft CMS 5.0.0 or later
- PHP 8.2 or later

## Installation

Via the Plugin Store, search for **"Agent Ready"** and install.

Or via Composer:

```bash
composer require marktplatz/craft-agent-ready
php craft plugin/install agent-ready
```

## Quickstart

1. Install the plugin and open **Agent Ready → Dashboard** in the control panel.
2. The default configuration enables `robots.txt`, `llms.txt`, Content-Signals, and the `Link:` header — that alone pushes most sites above 50/100.
3. Open the **Capabilities** tab in Settings to fill in your MCP Server Card and any Agent Skills you expose.
4. Click **Re-Check** to confirm, then **Verify on isitagentready.com** for the public score.

## Configuration

Tiered configuration:

- **Dashboard toggles** — one click per feature, for everything that has a sensible default.
- **Settings tabs** — deeper fields (per-section `llms.txt` selection, MCP Server Card JSON, JWKS upload, per-bot rules, OAuth provider URLs).
- **`config/agent-ready.php`** — environment-aware overrides via Craft's config system.

## Pricing & License

Commercial plugin, licensed via the Craft Plugin Store. See [LICENSE.md](LICENSE.md).

## Support

- Issues: [github.com/marktplatz/craft-agent-ready/issues](https://github.com/marktplatz/craft-agent-ready/issues)
- Docs: see `/docs` in this repository

## Credits

Built by Marktplatz. Standards by Cloudflare, IETF, Anthropic (MCP), and the broader agentic-web community.
