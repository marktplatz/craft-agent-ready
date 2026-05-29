<?php

namespace marktplatz\agentready\services;

use marktplatz\agentready\AgentReady;
use Craft;
use yii\base\Component;

class McpService extends Component
{
    /**
     * @return array<string, mixed>
     */
    public function buildServerCard(): array
    {
        $settings = AgentReady::$plugin->getSettings();
        $baseUrl = rtrim((string)Craft::$app->getSites()->getCurrentSite()->getBaseUrl(), '/');

        return [
            'name' => $settings->mcpServerName !== '' ? $settings->mcpServerName : Craft::$app->getSites()->getCurrentSite()->getName(),
            'description' => $settings->mcpServerDescription,
            'version' => '1.0.0',
            'endpoint' => $settings->mcpServerEndpoint !== '' ? $settings->mcpServerEndpoint : "{$baseUrl}/mcp",
            'transport' => 'streamable-http',
            'authentication' => [
                'type' => $settings->mcpServerAuth,
            ],
            'capabilities' => [
                'tools' => true,
                'resources' => true,
                'prompts' => false,
            ],
        ];
    }

    /**
     * @return array{server: array<string, mixed>}
     */
    public function buildLegacyMcpJson(): array
    {
        return ['server' => $this->buildServerCard()];
    }
}
