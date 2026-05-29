<?php

namespace marktplatz\agentready\services;

use marktplatz\agentready\AgentReady;
use Craft;
use yii\base\Component;
use yii\web\Response;

class LinkHeaderService extends Component
{
    public function apply(Response $response): void
    {
        // EVENT_BEFORE_SEND fires before Response::prepare(), so the Content-Type
        // header is not set yet for template/element responses. Check the response
        // format instead, which is already finalized at this point. Craft renders
        // templates with its own 'template' format rather than Yii's 'html'.
        $contentType = $response->headers->get('Content-Type', '');
        $htmlFormats = [Response::FORMAT_HTML, 'template'];
        $isHtml = in_array($response->format, $htmlFormats, true)
            || (is_string($contentType) && str_contains($contentType, 'text/html'));
        if (!$isHtml) {
            return;
        }

        $links = $this->collect();
        if (empty($links)) {
            return;
        }

        $existing = $response->headers->get('Link');
        $value = implode(', ', $links);
        if (is_string($existing) && $existing !== '') {
            $value = "{$existing}, {$value}";
        }
        $response->headers->set('Link', $value);
    }

    /**
     * @return string[]
     */
    private function collect(): array
    {
        $settings = AgentReady::$plugin->getSettings();
        $base = rtrim((string)Craft::$app->getSites()->getCurrentSite()->getBaseUrl(), '/');
        $links = [];

        if ($settings->llmsEnabled) {
            $links[] = "<{$base}/llms.txt>; rel=\"llms\"";
        }
        if ($settings->apiCatalogEnabled) {
            $links[] = "<{$base}/.well-known/api-catalog>; rel=\"api-catalog\"";
        }
        if ($settings->mcpEnabled) {
            $links[] = "<{$base}/.well-known/mcp.json>; rel=\"mcp-server\"";
        }
        if ($settings->agentSkillsEnabled) {
            $links[] = "<{$base}/.well-known/agent-skills/index.json>; rel=\"agent-skills\"";
        }
        if ($settings->oauthDiscoveryEnabled) {
            $links[] = "<{$base}/.well-known/oauth-authorization-server>; rel=\"oauth-authorization-server\"";
            $links[] = "<{$base}/.well-known/oauth-protected-resource>; rel=\"oauth-protected-resource\"";
        }

        return $links;
    }
}
