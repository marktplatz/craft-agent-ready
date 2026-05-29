# Getting Started

This guide walks you from installation to a green Agent Readiness Score in roughly 10 minutes.

## 1. Install

Plugin Store:

1. In the Craft control panel, open **Plugin Store**.
2. Search for **Agent Ready**.
3. Click **Buy now** or **Try for free** (Craft’s 30-day trial covers commercial plugins).
4. Once Craft installs and enables the plugin, a new **Agent Ready** section appears in the left navigation.

Composer:

```bash
composer require marktplatz/craft-agent-ready
php craft plugin/install agent-ready
```

## 2. Open the dashboard

Open **Agent Ready** in the CP nav. You see:

- A score ring (0–100) computed from your current configuration.
- A breakdown card per dimension with inline toggles.
- A **Quick Wins** list of the highest-impact remaining improvements.

The defaults already cover `robots.txt`, `llms.txt`, Content-Signals, and the `Link:` response header. That alone usually lands a fresh site between 50 and 65 points.

## 3. Fill in the capability fields

Open **Settings → Capabilities** to configure values that need your input:

- **MCP Server Card** — name, description, endpoint, authentication type.
- **API Catalog** — up to 5 API descriptors (OpenAPI URL, doc URL, status URL).
- **Agent Skills** — up to 5 skills with handle, name, description, endpoint.
- **OAuth discovery** — paste the URL of your existing IdP discovery document, or a JSON document.
- **`auth.md`** — a plain-Markdown explanation of how agents authenticate against your APIs.

Save and click **Re-Check** on the dashboard. Most sites reach 85+ at this stage.

## 4. Verify externally

Click **Verify on isitagentready.com** in the hero area. The official Cloudflare score is authoritative and updates faster than this plugin can — treat large deltas as a signal to update the plugin.

## 5. Roll changes through Craft project config

All settings live in `project.yaml` under the plugin handle. Commit the file to git and deploy as you would for any Craft project config change.
