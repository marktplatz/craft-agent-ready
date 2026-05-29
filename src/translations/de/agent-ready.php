<?php

/**
 * German translations for the Agent Ready plugin.
 *
 * The English source string is the key. Technical identifiers (file names,
 * protocol names like x402/ACP, header names) are intentionally left as-is.
 */

return [
    // Dashboard
    'Agent Readiness' => 'Agent-Readiness',
    'Estimated locally — for the authoritative result, run the public check on isitagentready.com.' => 'Lokal geschätzt — das maßgebliche Ergebnis liefert der öffentliche Check auf isitagentready.com.',
    'Last checked' => 'Zuletzt geprüft',
    'Re-Check' => 'Erneut prüfen',
    'Verify on isitagentready.com' => 'Auf isitagentready.com prüfen',
    'Quick Wins' => 'Schnelle Erfolge',
    'points' => 'Punkte',
    'pts' => 'Pkt.',
    'bonus' => 'Bonus',
    'needs configuration' => 'Konfiguration erforderlich',
    'Configure' => 'Konfigurieren',
    'Enable' => 'Aktivieren',
    'Preview' => 'Vorschau',

    // Navigation / tabs
    'Dashboard' => 'Dashboard',
    'Settings' => 'Einstellungen',
    'Back to Dashboard' => 'Zurück zum Dashboard',
    'Save' => 'Speichern',

    // Dimension names (settings tabs + dashboard cards)
    'Discoverability' => 'Auffindbarkeit',
    'Content' => 'Inhalt',
    'Bot Access' => 'Bot-Zugriff',
    'Bot Access Control' => 'Bot-Zugriffssteuerung',
    'Capabilities' => 'Funktionen',
    'Commerce' => 'Commerce',
    'Commerce (bonus)' => 'Commerce (Bonus)',
    'Advanced' => 'Erweitert',

    // Discoverability settings
    'Help agents find your site and its key resources.' => 'Hilf Agenten, deine Website und ihre wichtigsten Ressourcen zu finden.',
    'Serve /robots.txt' => '/robots.txt ausliefern',
    'Replace any static robots.txt with a dynamic version that includes AI-bot rules.' => 'Ersetzt eine statische robots.txt durch eine dynamische Version mit KI-Bot-Regeln.',
    'Inject Link response headers' => 'Link-Response-Header einfügen',
    'Adds RFC 8288 Link headers pointing to /.well-known/* resources on every HTML page.' => 'Fügt auf jeder HTML-Seite RFC-8288-Link-Header hinzu, die auf /.well-known/*-Ressourcen verweisen.',
    'Auto-detect sitemap' => 'Sitemap automatisch erkennen',
    'Detects SEOmatic, Sprout SEO, or SEO Generator and references their sitemap in robots.txt.' => 'Erkennt SEOmatic, Sprout SEO oder SEO Generator und verweist in der robots.txt auf deren Sitemap.',
    'Sitemap URL override' => 'Sitemap-URL überschreiben',
    'Leave blank to auto-detect. Set explicitly if you serve a sitemap from a non-standard path.' => 'Leer lassen für automatische Erkennung. Explizit setzen, wenn die Sitemap unter einem abweichenden Pfad liegt.',
    'AI bot rules' => 'KI-Bot-Regeln',
    'Per-bot allow/disallow in robots.txt. Defaults reflect Cloudflare’s recommended baseline. Add, remove, or reorder bots as new crawlers appear.' => 'Allow/Disallow pro Bot in der robots.txt. Die Voreinstellungen entsprechen Cloudflares empfohlener Baseline. Füge Bots hinzu, entferne oder sortiere sie, sobald neue Crawler auftauchen.',
    'The user-agent token as it appears in robots.txt (e.g. GPTBot, ClaudeBot, Google-Extended).' => 'Das User-Agent-Token, wie es in der robots.txt erscheint (z. B. GPTBot, ClaudeBot, Google-Extended).',
    'User-agent' => 'User-Agent',
    'Add a bot' => 'Bot hinzufügen',
    'Bot' => 'Bot',
    'Rule' => 'Regel',
    'Allow' => 'Erlauben',
    'Disallow' => 'Verbieten',

    // Content settings
    'Expose your content in formats that AI agents understand.' => 'Stelle deine Inhalte in Formaten bereit, die KI-Agenten verstehen.',
    'Serve /llms.txt' => '/llms.txt ausliefern',
    'Serve /llms-full.txt (full bodies)' => '/llms-full.txt ausliefern (vollständige Inhalte)',
    'Larger payload — every entry’s full Markdown body. Enable only if your site is small enough.' => 'Größere Datenmenge — der vollständige Markdown-Inhalt jedes Eintrags. Nur aktivieren, wenn deine Website klein genug ist.',
    'llms.txt intro' => 'llms.txt-Einleitung',
    'Documentation and product information for the Acme Corp website.' => 'Dokumentation und Produktinformationen für die Website der Acme Corp.',
    'Include sections in llms.txt' => 'Sections in llms.txt einbeziehen',
    'Leave all unchecked to include every section.' => 'Nichts auswählen, um alle Sections einzubeziehen.',
    'Markdown body fields (comma-separated handles)' => 'Markdown-Inhaltsfelder (kommagetrennte Handles)',
    'Field handles to convert to Markdown for llms-full.txt and .md responses.' => 'Feld-Handles, die für llms-full.txt und .md-Antworten in Markdown umgewandelt werden.',
    'Accept: text/markdown negotiation' => 'Accept: text/markdown-Aushandlung',
    'When agents send Accept: text/markdown, return the entry as Markdown instead of HTML.' => 'Wenn Agenten Accept: text/markdown senden, wird der Eintrag als Markdown statt als HTML zurückgegeben.',
    '.md URL fallback' => '.md-URL-Fallback',
    'Any entry URL with .md appended will serve the Markdown version.' => 'Jede Eintrags-URL mit angehängtem .md liefert die Markdown-Version.',
    'llms.txt cache TTL (seconds)' => 'llms.txt-Cache-TTL (Sekunden)',

    // Bot Access settings
    'Declare your AI usage preferences and authenticate trusted bots.' => 'Lege deine KI-Nutzungspräferenzen fest und authentifiziere vertrauenswürdige Bots.',
    'Emit Content-Signal directive in robots.txt' => 'Content-Signal-Direktive in robots.txt ausgeben',
    'Signal' => 'Signal',
    'Value' => 'Wert',
    'Web Bot Auth' => 'Web Bot Auth',
    'Publish JWKS at /.well-known/http-message-signatures-directory' => 'JWKS unter /.well-known/http-message-signatures-directory veröffentlichen',
    'JWKS JSON' => 'JWKS-JSON',
    'Public key set used by clients to verify HTTP message signatures from bots originating from this site.' => 'Öffentlicher Schlüsselsatz, mit dem Clients HTTP-Message-Signaturen von Bots dieser Website verifizieren.',

    // Capabilities settings
    'Advertise tools, APIs, and authentication for agents.' => 'Mache Tools, APIs und Authentifizierung für Agenten sichtbar.',
    'API Catalog (RFC 9727)' => 'API-Katalog (RFC 9727)',
    'Serve /.well-known/api-catalog' => '/.well-known/api-catalog ausliefern',
    'Name' => 'Name',
    'URL' => 'URL',
    'Type' => 'Typ',
    'MCP Server Card' => 'MCP-Server-Card',
    'Serve /.well-known/mcp/server-card.json' => '/.well-known/mcp/server-card.json ausliefern',
    'Server name' => 'Servername',
    'Description' => 'Beschreibung',
    'Endpoint URL' => 'Endpoint-URL',
    'Authentication' => 'Authentifizierung',
    'None' => 'Keine',
    'Bearer token' => 'Bearer-Token',
    'OAuth 2.0' => 'OAuth 2.0',
    'Agent Skills' => 'Agent Skills',
    'Serve /.well-known/agent-skills/' => '/.well-known/agent-skills/ ausliefern',
    'Handle' => 'Handle',
    'Endpoint' => 'Endpoint',
    'OAuth discovery' => 'OAuth-Discovery',
    'Serve OAuth discovery endpoints' => 'OAuth-Discovery-Endpoints ausliefern',
    'Authorization server' => 'Authorization Server',
    'Either a URL (we will 302-redirect) or a JSON document (we will serve it).' => 'Entweder eine URL (wir leiten per 302 weiter) oder ein JSON-Dokument (wir liefern es aus).',
    'Protected resource' => 'Protected Resource',
    'Either a URL or a JSON document.' => 'Entweder eine URL oder ein JSON-Dokument.',
    'Serve /auth.md' => '/auth.md ausliefern',
    'Markdown content' => 'Markdown-Inhalt',

    // Commerce settings
    'Optional, agent-driven commerce protocols. These are not part of the Cloudflare score but are checked on isitagentready.com.' => 'Optionale, agentengesteuerte Commerce-Protokolle. Sie zählen nicht zum Cloudflare-Score, werden aber auf isitagentready.com geprüft.',
    'These standards are still evolving. The toggles below advertise support so that crawlers see them; producing live transactions requires additional integration work outside this plugin.' => 'Diese Standards entwickeln sich noch. Die Schalter unten signalisieren Unterstützung, damit Crawler sie sehen; echte Transaktionen erfordern zusätzliche Integration außerhalb dieses Plugins.',
    'x402 (HTTP 402 Payment Required)' => 'x402 (HTTP 402 Payment Required)',
    'ACP (Agentic Commerce Protocol)' => 'ACP (Agentic Commerce Protocol)',
    'UCP (Universal Commerce Protocol)' => 'UCP (Universal Commerce Protocol)',
    'MPP (Merchant Payment Protocol)' => 'MPP (Merchant Payment Protocol)',

    // Advanced settings
    'Debug mode' => 'Debug-Modus',
    'Logs every served endpoint to Craft’s log so you can trace agent requests.' => 'Protokolliert jeden ausgelieferten Endpoint in Crafts Log, um Agenten-Anfragen nachzuvollziehen.',
    'Diagnostics cache TTL (seconds)' => 'Diagnose-Cache-TTL (Sekunden)',
    'How long the dashboard re-uses its last computed score.' => 'Wie lange das Dashboard den zuletzt berechneten Score wiederverwendet.',
    'Export / import' => 'Export / Import',
    'Settings are stored in your Craft project.yaml. To copy this configuration between environments, commit project.yaml to git as you would for any other Craft project config.' => 'Die Einstellungen werden in der project.yaml von Craft gespeichert. Um diese Konfiguration zwischen Umgebungen zu übertragen, committe project.yaml wie jede andere Craft-Projektkonfiguration in Git.',

    // Diagnostics check labels
    'Link response headers' => 'Link-Response-Header',
    'Sitemap reference' => 'Sitemap-Verweis',
    'Content-Signal directives' => 'Content-Signal-Direktiven',
    'Web Bot Auth public-key directory' => 'Web-Bot-Auth-Public-Key-Verzeichnis',
    'x402 payments' => 'x402-Zahlungen',

    // Console command
    'Agent Ready local check' => 'Agent-Ready – lokale Prüfung',
    'Score: {score} / 100' => 'Score: {score} / 100',

    // Notices & validation
    'Settings saved.' => 'Einstellungen gespeichert.',
    'Could not save settings.' => 'Einstellungen konnten nicht gespeichert werden.',
    '“{value}” is not a valid URL.' => '„{value}“ ist keine gültige URL.',
    'Content-Signal "{key}" must be "yes" or "no".' => 'Content-Signal „{key}“ muss „yes“ oder „no“ sein.',
    'JWKS must be a JSON object containing a "keys" array.' => 'JWKS muss ein JSON-Objekt mit einem „keys“-Array sein.',
];
