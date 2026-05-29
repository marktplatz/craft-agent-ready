<?php

namespace marktplatz\agentready\services;

use marktplatz\agentready\AgentReady;
use Craft;
use yii\base\Component;

class ApiCatalogService extends Component
{
    /**
     * @return array{linkset: array<int, array<string, mixed>>}
     */
    public function build(): array
    {
        $settings = AgentReady::$plugin->getSettings();
        $anchor = rtrim((string)Craft::$app->getSites()->getCurrentSite()->getBaseUrl(), '/');

        $links = [
            'anchor' => $anchor,
            'service-desc' => [],
            'service-doc' => [],
            'status' => [],
        ];

        foreach ($settings->apiCatalog as $entry) {
            $href = $entry['url'] ?? '';
            $type = $entry['type'] ?? 'service-desc';
            $contentType = $this->inferContentType($entry['name'] ?? '', $href);
            if ($href === '') {
                continue;
            }
            $bucket = match ($type) {
                'service-doc', 'doc' => 'service-doc',
                'status' => 'status',
                default => 'service-desc',
            };
            $links[$bucket][] = ['href' => $href, 'type' => $contentType];
        }

        foreach (['service-desc', 'service-doc', 'status'] as $key) {
            if (empty($links[$key])) {
                unset($links[$key]);
            }
        }

        return ['linkset' => [$links]];
    }

    private function inferContentType(string $name, string $href): string
    {
        $lower = strtolower($href);
        if (str_ends_with($lower, '.json')) {
            return str_contains($lower, 'openapi') || str_contains(strtolower($name), 'openapi')
                ? 'application/openapi+json'
                : 'application/json';
        }
        if (str_ends_with($lower, '.yaml') || str_ends_with($lower, '.yml')) {
            return 'application/openapi+yaml';
        }
        return 'text/html';
    }
}
