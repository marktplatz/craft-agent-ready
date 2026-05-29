<?php

namespace marktplatz\agentready\models;

use Craft;
use craft\base\Model;

class Settings extends Model
{
    // Discoverability
    public bool $robotsEnabled = true;
    public bool $linkHeadersEnabled = true;
    public bool $sitemapFallbackEnabled = true;
    public ?string $sitemapUrl = null;

    /**
     * Per-bot rules. Keys are user-agent tokens, values 'allow' | 'disallow'.
     * @var array<string, string>
     */
    public array $aiBots = [
        'GPTBot' => 'allow',
        'ChatGPT-User' => 'allow',
        'ClaudeBot' => 'allow',
        'Claude-User' => 'allow',
        'PerplexityBot' => 'allow',
        'CCBot' => 'disallow',
        'Google-Extended' => 'allow',
        'Bytespider' => 'disallow',
        'anthropic-ai' => 'allow',
        'Applebot-Extended' => 'allow',
    ];

    // Content
    public bool $llmsEnabled = true;
    public bool $llmsFullEnabled = true;
    public bool $markdownNegotiationEnabled = true;
    public bool $markdownUrlFallbackEnabled = true;
    public string $llmsIntro = '';

    /** @var string[] Section handles to include in llms.txt */
    public array $llmsSections = [];

    /** @var string[] Field handles to convert into the Markdown body */
    public array $markdownFields = ['body', 'content', 'richText'];

    public int $llmsCacheTtl = 86400;

    // Bot Access Control
    public bool $contentSignalEnabled = true;

    /** @var array{ai-train: string, search: string, ai-input: string} */
    public array $contentSignal = [
        'ai-train' => 'no',
        'search' => 'yes',
        'ai-input' => 'yes',
    ];

    public bool $webBotAuthEnabled = false;
    public string $webBotAuthJwks = '';

    // Capabilities
    public bool $apiCatalogEnabled = false;

    /** @var array<int, array{name: string, url: string, type: string}> */
    public array $apiCatalog = [];

    public bool $mcpEnabled = false;
    public string $mcpServerName = '';
    public string $mcpServerDescription = '';
    public string $mcpServerEndpoint = '';
    public string $mcpServerAuth = 'none';

    public bool $agentSkillsEnabled = false;

    /** @var array<int, array{handle: string, name: string, description: string, endpoint: string}> */
    public array $agentSkills = [];

    public bool $oauthDiscoveryEnabled = false;
    public string $oauthAuthorizationServer = '';
    public string $oauthProtectedResource = '';

    public bool $authMdEnabled = false;
    public string $authMdContent = '';

    // Commerce (off by default)
    public bool $x402Enabled = false;
    public bool $acpEnabled = false;
    public bool $ucpEnabled = false;
    public bool $mppEnabled = false;

    // Advanced
    public bool $debugMode = false;
    public int $diagnosticsCacheTtl = 300;

    protected function defineRules(): array
    {
        return [
            [['contentSignal'], 'validateContentSignal'],
            [['llmsCacheTtl', 'diagnosticsCacheTtl'], 'integer', 'min' => 0],
            // mcpServerEndpoint and sitemapUrl are URLs, but we use a lenient
            // check (FILTER_VALIDATE_URL) rather than Yii's strict url validator,
            // which rejects hosts without a TLD such as "localhost" or internal
            // hostnames. oauthAuthorizationServer / oauthProtectedResource are
            // intentionally not validated here — they accept a URL or raw JSON.
            [['mcpServerEndpoint', 'sitemapUrl'], 'validateOptionalUrl'],
            [['webBotAuthJwks'], 'validateJwks', 'skipOnEmpty' => true],
        ];
    }

    public function validateContentSignal(string $attribute): void
    {
        $allowed = ['yes', 'no'];
        foreach (['ai-train', 'search', 'ai-input'] as $key) {
            $value = $this->contentSignal[$key] ?? null;
            if (!in_array($value, $allowed, true)) {
                $this->addError($attribute, Craft::t('agent-ready', 'Content-Signal "{key}" must be "yes" or "no".', ['key' => $key]));
            }
        }
    }

    public function validateOptionalUrl(string $attribute): void
    {
        $value = trim((string)($this->{$attribute} ?? ''));
        if ($value === '') {
            return;
        }
        if (filter_var($value, FILTER_VALIDATE_URL) === false) {
            $this->addError($attribute, Craft::t('agent-ready', '“{value}” is not a valid URL.', ['value' => $value]));
        }
    }

    public function validateJwks(string $attribute): void
    {
        $decoded = json_decode($this->webBotAuthJwks, true);
        if (!is_array($decoded) || !isset($decoded['keys']) || !is_array($decoded['keys'])) {
            $this->addError($attribute, Craft::t('agent-ready', 'JWKS must be a JSON object containing a "keys" array.'));
        }
    }
}
