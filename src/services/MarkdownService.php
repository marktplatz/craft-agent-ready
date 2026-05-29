<?php

namespace marktplatz\agentready\services;

use marktplatz\agentready\AgentReady;
use Craft;
use craft\base\ElementInterface;
use craft\elements\Entry;
use craft\helpers\StringHelper;
use League\HTMLToMarkdown\HtmlConverter;
use yii\base\Component;

class MarkdownService extends Component
{
    private ?HtmlConverter $converter = null;

    public function entryToMarkdown(Entry $entry): string
    {
        $settings = AgentReady::$plugin->getSettings();
        $cacheKey = "agent-ready:md:entry:{$entry->id}:{$entry->dateUpdated?->getTimestamp()}";
        $cache = Craft::$app->getCache();
        $cached = $cache->get($cacheKey);
        if (is_string($cached)) {
            return $cached;
        }

        $parts = [];
        $parts[] = "# {$entry->title}";
        $parts[] = '';

        foreach ($settings->markdownFields as $handle) {
            $value = $entry->{$handle} ?? null;
            if ($value === null) {
                continue;
            }
            $html = is_object($value) && method_exists($value, '__toString')
                ? (string)$value
                : (is_string($value) ? $value : '');
            if ($html === '') {
                continue;
            }
            $parts[] = $this->getConverter()->convert($html);
            $parts[] = '';
        }

        $markdown = trim(implode("\n", $parts)) . "\n";
        $cache->set($cacheKey, $markdown, 86400, new \yii\caching\TagDependency([
            'tags' => ["element::Entry::{$entry->id}"],
        ]));

        return $markdown;
    }

    public function findEntryByUri(string $uri): ?Entry
    {
        $uri = trim($uri, '/');
        if ($uri === '') {
            $uri = '__home__';
        }

        return Entry::find()
            ->uri($uri)
            ->site('*')
            ->unique()
            ->one();
    }

    public function invalidateCache(ElementInterface $element): void
    {
        \yii\caching\TagDependency::invalidate(Craft::$app->getCache(), [
            "element::Entry::{$element->id}",
        ]);
    }

    public function clientPrefersMarkdown(): bool
    {
        $accept = Craft::$app->getRequest()->getHeaders()->get('Accept', '');
        if (!is_string($accept) || $accept === '') {
            return false;
        }
        return StringHelper::contains($accept, 'text/markdown', false);
    }

    public function negotiate(\yii\web\Response $response, string $uri): void
    {
        // Only negotiate template/HTML responses. At EVENT_BEFORE_SEND the
        // Content-Type header is not set yet, so rely on the response format
        // (Craft uses 'template'; Yii uses 'html').
        $contentType = $response->headers->get('Content-Type', '');
        $htmlFormats = [\yii\web\Response::FORMAT_HTML, 'template'];
        $isHtml = in_array($response->format, $htmlFormats, true)
            || (is_string($contentType) && str_contains($contentType, 'text/html'));
        if (!$isHtml) {
            return;
        }
        $entry = $this->findEntryByUri($uri);
        if ($entry === null) {
            return;
        }
        $response->format = \yii\web\Response::FORMAT_RAW;
        $response->headers->set('Content-Type', 'text/markdown; charset=utf-8');
        $response->headers->set('Vary', 'Accept');
        $response->data = $this->entryToMarkdown($entry);
    }

    private function getConverter(): HtmlConverter
    {
        if ($this->converter === null) {
            $this->converter = new HtmlConverter([
                'strip_tags' => true,
                'remove_nodes' => 'script style',
                'header_style' => 'atx',
                'hard_break' => false,
            ]);
        }
        return $this->converter;
    }
}
