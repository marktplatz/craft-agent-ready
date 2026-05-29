<?php

namespace marktplatz\agentready\services;

use marktplatz\agentready\AgentReady;
use Craft;
use yii\base\Component;

class AgentSkillsService extends Component
{
    /**
     * @return array{skills: array<int, array<string, string>>}
     */
    public function buildIndex(): array
    {
        $settings = AgentReady::$plugin->getSettings();
        $base = rtrim((string)Craft::$app->getSites()->getCurrentSite()->getBaseUrl(), '/');

        $skills = [];
        foreach ($settings->agentSkills as $skill) {
            $handle = $skill['handle'] ?? '';
            if ($handle === '') {
                continue;
            }
            $skills[] = [
                'handle' => $handle,
                'name' => $skill['name'] ?? $handle,
                'description' => $skill['description'] ?? '',
                'url' => "{$base}/.well-known/agent-skills/{$handle}.json",
            ];
        }

        return ['skills' => $skills];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function buildSkill(string $handle): ?array
    {
        $settings = AgentReady::$plugin->getSettings();
        foreach ($settings->agentSkills as $skill) {
            if (($skill['handle'] ?? null) === $handle) {
                return [
                    'handle' => $skill['handle'],
                    'name' => $skill['name'] ?? $skill['handle'],
                    'description' => $skill['description'] ?? '',
                    'endpoint' => $skill['endpoint'] ?? '',
                ];
            }
        }
        return null;
    }
}
