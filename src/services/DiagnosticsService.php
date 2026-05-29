<?php

namespace marktplatz\agentready\services;

use marktplatz\agentready\AgentReady;
use marktplatz\agentready\models\Settings;
use Craft;
use yii\base\Component;

class DiagnosticsService extends Component
{
    private const STATUS_OK = 'ok';
    private const STATUS_DISABLED = 'disabled';
    private const STATUS_MISCONFIGURED = 'misconfigured';

    /**
     * @return array<string, mixed>
     */
    public function getReport(): array
    {
        $settings = AgentReady::$plugin->getSettings();
        $dimensions = $this->buildDimensions($settings);

        $totalScore = 0;
        $totalMax = 0;
        foreach ($dimensions as $key => $dimension) {
            if ($dimension['scored']) {
                $totalScore += $dimension['score'];
                $totalMax += $dimension['max'];
            }
        }

        return [
            'total_score' => $totalMax > 0 ? (int) round(($totalScore / $totalMax) * 100) : 0,
            'total_raw' => $totalScore,
            'total_max' => $totalMax,
            'dimensions' => $dimensions,
            'quick_wins' => $this->buildQuickWins($dimensions),
            'last_checked' => (new \DateTimeImmutable())->format(DATE_ATOM),
        ];
    }

    /**
     * Maps a feature key to its setting attribute.
     *
     * @return array<string, string>
     */
    public function featureMap(): array
    {
        return [
            'discoverability.robots' => 'robotsEnabled',
            'discoverability.linkHeaders' => 'linkHeadersEnabled',
            'discoverability.sitemap' => 'sitemapFallbackEnabled',
            'content.llms' => 'llmsEnabled',
            'content.llmsFull' => 'llmsFullEnabled',
            'content.markdownNegotiation' => 'markdownNegotiationEnabled',
            'content.markdownUrlFallback' => 'markdownUrlFallbackEnabled',
            'botAccess.contentSignal' => 'contentSignalEnabled',
            'botAccess.webBotAuth' => 'webBotAuthEnabled',
            'capabilities.apiCatalog' => 'apiCatalogEnabled',
            'capabilities.mcp' => 'mcpEnabled',
            'capabilities.agentSkills' => 'agentSkillsEnabled',
            'capabilities.oauthDiscovery' => 'oauthDiscoveryEnabled',
            'capabilities.authMd' => 'authMdEnabled',
            'commerce.x402' => 'x402Enabled',
            'commerce.acp' => 'acpEnabled',
            'commerce.ucp' => 'ucpEnabled',
            'commerce.mpp' => 'mppEnabled',
        ];
    }

    public function toggleFeature(string $key, bool $enabled): bool
    {
        $map = $this->featureMap();
        if (!isset($map[$key])) {
            return false;
        }
        $attr = $map[$key];
        $settings = AgentReady::$plugin->getSettings();
        $settings->{$attr} = $enabled;
        return Craft::$app->getPlugins()->savePluginSettings(AgentReady::$plugin, $settings->toArray());
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function buildDimensions(Settings $s): array
    {
        $sitemapConfigured = $s->sitemapUrl !== null && $s->sitemapUrl !== ''
            || AgentReady::$plugin->robots->detectSitemapUrl() !== null;

        return [
            'discoverability' => $this->dimension('Discoverability', true, [
                $this->check('discoverability.robots', 'robots.txt', $s->robotsEnabled, 10, true, 'discoverability', '/robots.txt'),
                $this->check('discoverability.linkHeaders', 'Link response headers', $s->linkHeadersEnabled, 8, true, 'discoverability'),
                $this->check('discoverability.sitemap', 'Sitemap reference', $s->sitemapFallbackEnabled, 7, $sitemapConfigured, 'discoverability'),
            ]),
            'content' => $this->dimension('Content', true, [
                $this->check('content.llms', 'llms.txt', $s->llmsEnabled, 8, true, 'content', '/llms.txt'),
                $this->check('content.llmsFull', 'llms-full.txt', $s->llmsFullEnabled, 5, true, 'content', '/llms-full.txt'),
                $this->check('content.markdownNegotiation', 'Accept: text/markdown negotiation', $s->markdownNegotiationEnabled, 7, true, 'content'),
                $this->check('content.markdownUrlFallback', '.md URL fallback', $s->markdownUrlFallbackEnabled, 5, true, 'content'),
            ]),
            'botAccess' => $this->dimension('Bot Access Control', true, [
                $this->check('botAccess.contentSignal', 'Content-Signal directives', $s->contentSignalEnabled, 15, true, 'bot-access'),
                $this->check('botAccess.webBotAuth', 'Web Bot Auth public-key directory', $s->webBotAuthEnabled, 10, $s->webBotAuthJwks !== '', 'bot-access', '/.well-known/http-message-signatures-directory'),
            ]),
            'capabilities' => $this->dimension('Capabilities', true, [
                $this->check('capabilities.apiCatalog', 'API Catalog (RFC 9727)', $s->apiCatalogEnabled, 5, !empty($s->apiCatalog), 'capabilities', '/.well-known/api-catalog'),
                $this->check('capabilities.mcp', 'MCP Server Card', $s->mcpEnabled, 8, $s->mcpServerEndpoint !== '', 'capabilities', '/.well-known/mcp/server-card.json'),
                $this->check('capabilities.agentSkills', 'Agent Skills', $s->agentSkillsEnabled, 4, !empty($s->agentSkills), 'capabilities', '/.well-known/agent-skills/index.json'),
                $this->check('capabilities.oauthDiscovery', 'OAuth discovery', $s->oauthDiscoveryEnabled, 5, $s->oauthAuthorizationServer !== '', 'capabilities'),
                $this->check('capabilities.authMd', 'auth.md', $s->authMdEnabled, 3, $s->authMdContent !== '', 'capabilities', '/auth.md'),
            ]),
            'commerce' => $this->dimension('Commerce (bonus)', false, [
                $this->check('commerce.x402', 'x402 payments', $s->x402Enabled, 5, true, 'commerce'),
                $this->check('commerce.acp', 'ACP (Agentic Commerce Protocol)', $s->acpEnabled, 5, true, 'commerce'),
                $this->check('commerce.ucp', 'UCP (Universal Commerce Protocol)', $s->ucpEnabled, 5, true, 'commerce'),
                $this->check('commerce.mpp', 'MPP (Merchant Payment Protocol)', $s->mppEnabled, 5, true, 'commerce'),
            ]),
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $checks
     * @return array<string, mixed>
     */
    private function dimension(string $label, bool $scored, array $checks): array
    {
        $score = 0;
        $max = 0;
        foreach ($checks as $c) {
            $max += $c['weight'];
            if ($c['status'] === self::STATUS_OK) {
                $score += $c['weight'];
            }
        }
        return [
            'label' => Craft::t('agent-ready', $label),
            'scored' => $scored,
            'score' => $score,
            'max' => $max,
            'percentage' => $max > 0 ? (int) round(($score / $max) * 100) : 0,
            'checks' => $checks,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function check(string $key, string $label, bool $enabled, int $weight, bool $configured, string $settingsTab, ?string $previewPath = null): array
    {
        $status = match (true) {
            !$enabled => self::STATUS_DISABLED,
            !$configured => self::STATUS_MISCONFIGURED,
            default => self::STATUS_OK,
        };

        return [
            'key' => $key,
            'label' => Craft::t('agent-ready', $label),
            'status' => $status,
            'enabled' => $enabled,
            'configured' => $configured,
            'weight' => $weight,
            'settings_tab' => $settingsTab,
            'preview_path' => $previewPath,
        ];
    }

    /**
     * @param array<string, array<string, mixed>> $dimensions
     * @return array<int, array<string, mixed>>
     */
    private function buildQuickWins(array $dimensions): array
    {
        $wins = [];
        foreach ($dimensions as $dimension) {
            if (!$dimension['scored']) {
                continue;
            }
            foreach ($dimension['checks'] as $check) {
                if ($check['status'] === self::STATUS_OK) {
                    continue;
                }
                $wins[] = [
                    'feature' => $check['key'],
                    'label' => $check['label'],
                    'points' => $check['weight'],
                    'status' => $check['status'],
                    'settings_tab' => $check['settings_tab'],
                ];
            }
        }
        usort($wins, fn($a, $b) => $b['points'] <=> $a['points']);
        return array_slice($wins, 0, 5);
    }
}
