<?php

namespace marktplatz\agentready\services;

use marktplatz\agentready\AgentReady;
use yii\base\Component;

class OAuthDiscoveryService extends Component
{
    /**
     * @return array{kind: 'json'|'redirect', payload: array<string, mixed>|string}|null
     */
    public function resolveAuthorizationServer(): ?array
    {
        return $this->resolveSource(AgentReady::$plugin->getSettings()->oauthAuthorizationServer);
    }

    /**
     * @return array{kind: 'json'|'redirect', payload: array<string, mixed>|string}|null
     */
    public function resolveProtectedResource(): ?array
    {
        return $this->resolveSource(AgentReady::$plugin->getSettings()->oauthProtectedResource);
    }

    /**
     * @return array{kind: 'json'|'redirect', payload: array<string, mixed>|string}|null
     */
    private function resolveSource(string $source): ?array
    {
        if (!AgentReady::$plugin->getSettings()->oauthDiscoveryEnabled || $source === '') {
            return null;
        }

        $decoded = json_decode($source, true);
        if (is_array($decoded)) {
            return ['kind' => 'json', 'payload' => $decoded];
        }

        if (filter_var($source, FILTER_VALIDATE_URL) !== false) {
            return ['kind' => 'redirect', 'payload' => $source];
        }

        return null;
    }
}
