<?php

namespace marktplatz\agentready\services;

use marktplatz\agentready\AgentReady;
use yii\base\Component;

class BotAuthService extends Component
{
    /**
     * @return array<string, mixed>|null
     */
    public function getJwks(): ?array
    {
        $settings = AgentReady::$plugin->getSettings();
        if (!$settings->webBotAuthEnabled || $settings->webBotAuthJwks === '') {
            return null;
        }
        $decoded = json_decode($settings->webBotAuthJwks, true);
        if (!is_array($decoded) || !isset($decoded['keys']) || !is_array($decoded['keys'])) {
            return null;
        }
        return $decoded;
    }
}
