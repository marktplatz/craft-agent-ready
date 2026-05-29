<?php

namespace marktplatz\agentready\services;

use marktplatz\agentready\AgentReady;
use Craft;
use craft\base\ElementInterface;
use craft\elements\Entry;
use craft\helpers\StringHelper;
use yii\base\Component;

class LlmsService extends Component
{
    private const CACHE_KEY = 'agent-ready:llms';
    private const CACHE_KEY_FULL = 'agent-ready:llms-full';
    private const CACHE_TAG = 'agent-ready:llms';

    public function generate(): string
    {
        return $this->cached(self::CACHE_KEY, fn() => $this->build(false));
    }

    public function generateFull(): string
    {
        return $this->cached(self::CACHE_KEY_FULL, fn() => $this->build(true));
    }

    public function invalidateCache(ElementInterface $element): void
    {
        if (!$element instanceof Entry) {
            return;
        }
        \yii\caching\TagDependency::invalidate(Craft::$app->getCache(), [self::CACHE_TAG]);
    }

    private function build(bool $full): string
    {
        $settings = AgentReady::$plugin->getSettings();
        $siteName = Craft::$app->getSites()->getCurrentSite()->getName();
        $siteUrl = Craft::$app->getSites()->getCurrentSite()->getBaseUrl();

        $parts = [];
        $parts[] = "# {$siteName}";
        $parts[] = '';
        if ($settings->llmsIntro !== '') {
            $parts[] = "> {$settings->llmsIntro}";
            $parts[] = '';
        } else {
            $parts[] = "> Auto-generated index of " . rtrim((string)$siteUrl, '/') . " for AI agents.";
            $parts[] = '';
        }

        $sectionHandles = $settings->llmsSections;
        $allSections = Craft::$app->getEntries()->getAllSections();

        if (empty($sectionHandles)) {
            $sectionHandles = array_map(fn($s) => $s->handle, $allSections);
        }

        foreach ($sectionHandles as $handle) {
            $section = Craft::$app->getEntries()->getSectionByHandle($handle);
            if ($section === null) {
                continue;
            }

            $entries = Entry::find()
                ->section($handle)
                ->status(Entry::STATUS_LIVE)
                ->orderBy(['postDate' => SORT_DESC])
                ->limit(200)
                ->all();

            if (empty($entries)) {
                continue;
            }

            $parts[] = "## {$section->name}";
            $parts[] = '';

            foreach ($entries as $entry) {
                $url = $entry->getUrl();
                if ($url === null) {
                    continue;
                }
                $excerpt = $this->excerpt($entry);
                $line = "- [{$entry->title}]({$url})";
                if ($excerpt !== '') {
                    $line .= ": {$excerpt}";
                }
                $parts[] = $line;

                if ($full) {
                    $parts[] = '';
                    $parts[] = AgentReady::$plugin->markdown->entryToMarkdown($entry);
                    $parts[] = '';
                }
            }
            $parts[] = '';
        }

        return implode("\n", $parts);
    }

    private function excerpt(Entry $entry): string
    {
        $candidates = ['summary', 'excerpt', 'description', 'metaDescription'];
        foreach ($candidates as $handle) {
            $value = $entry->{$handle} ?? null;
            if (is_string($value) && $value !== '') {
                return $this->normalizeExcerpt($value);
            }
        }
        foreach (AgentReady::$plugin->getSettings()->markdownFields as $handle) {
            $value = $entry->{$handle} ?? null;
            if ($value === null) {
                continue;
            }
            $text = is_string($value) ? $value : (string)$value;
            $normalized = $this->normalizeExcerpt($text);
            if ($normalized !== '') {
                return $normalized;
            }
        }
        return '';
    }

    /**
     * Collapse all whitespace (including newlines) to single spaces so each
     * llms.txt bullet stays on one line, then truncate.
     */
    private function normalizeExcerpt(string $value): string
    {
        $text = trim((string)preg_replace('/\s+/', ' ', strip_tags($value)));
        return $text === '' ? '' : StringHelper::truncate($text, 160);
    }

    private function cached(string $key, callable $builder): string
    {
        $cache = Craft::$app->getCache();
        $ttl = AgentReady::$plugin->getSettings()->llmsCacheTtl;
        $cached = $cache->get($key);
        if (is_string($cached)) {
            return $cached;
        }
        $value = $builder();
        $cache->set($key, $value, $ttl, new \yii\caching\TagDependency(['tags' => [self::CACHE_TAG]]));
        return $value;
    }
}
