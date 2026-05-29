<?php

namespace marktplatz\agentready;

use marktplatz\agentready\models\Settings;
use marktplatz\agentready\services\AgentSkillsService;
use marktplatz\agentready\services\ApiCatalogService;
use marktplatz\agentready\services\BotAuthService;
use marktplatz\agentready\services\DiagnosticsService;
use marktplatz\agentready\services\LinkHeaderService;
use marktplatz\agentready\services\LlmsService;
use marktplatz\agentready\services\MarkdownService;
use marktplatz\agentready\services\McpService;
use marktplatz\agentready\services\OAuthDiscoveryService;
use marktplatz\agentready\services\RobotsService;
use Craft;
use craft\base\Model;
use craft\base\Plugin;
use craft\events\ElementEvent;
use craft\events\RegisterUrlRulesEvent;
use craft\helpers\UrlHelper;
use craft\services\Elements;
use craft\web\UrlManager;
use yii\base\Event;
use yii\web\Response;

/**
 * @property RobotsService $robots
 * @property LlmsService $llms
 * @property MarkdownService $markdown
 * @property ApiCatalogService $apiCatalog
 * @property McpService $mcp
 * @property AgentSkillsService $agentSkills
 * @property BotAuthService $botAuth
 * @property OAuthDiscoveryService $oauthDiscovery
 * @property LinkHeaderService $linkHeader
 * @property DiagnosticsService $diagnostics
 * @property Settings $settings
 * @method Settings getSettings()
 */
class AgentReady extends Plugin
{
    public string $schemaVersion = '1.0.0';
    public bool $hasCpSettings = true;
    public bool $hasCpSection = true;

    public static ?self $plugin = null;

    public function init(): void
    {
        parent::init();
        self::$plugin = $this;

        $this->setComponents([
            'robots' => RobotsService::class,
            'llms' => LlmsService::class,
            'markdown' => MarkdownService::class,
            'apiCatalog' => ApiCatalogService::class,
            'mcp' => McpService::class,
            'agentSkills' => AgentSkillsService::class,
            'botAuth' => BotAuthService::class,
            'oauthDiscovery' => OAuthDiscoveryService::class,
            'linkHeader' => LinkHeaderService::class,
            'diagnostics' => DiagnosticsService::class,
        ]);

        Craft::$app->onInit(function () {
            $this->registerSiteRoutes();
            $this->registerCpRoutes();
            $this->registerResponseFilters();
            $this->registerCacheInvalidation();
        });
    }

    protected function createSettingsModel(): ?Model
    {
        return new Settings();
    }

    protected function settingsHtmlContent(): ?string
    {
        return Craft::$app->view->renderTemplate('agent-ready/settings/_index', [
            'plugin' => $this,
            'settings' => $this->getSettings(),
        ]);
    }

    public function getSettingsResponse(): \yii\web\Response
    {
        return Craft::$app->controller->redirect(UrlHelper::cpUrl('agent-ready/settings'));
    }

    public function getCpNavItem(): ?array
    {
        $item = parent::getCpNavItem();
        if ($item === null) {
            return null;
        }

        $item['label'] = 'Agent Ready';
        $item['url'] = 'agent-ready';
        $item['subnav'] = [
            'dashboard' => ['label' => Craft::t('agent-ready', 'Dashboard'), 'url' => 'agent-ready'],
            'settings' => ['label' => Craft::t('agent-ready', 'Settings'), 'url' => 'agent-ready/settings'],
        ];

        return $item;
    }

    private function registerSiteRoutes(): void
    {
        Event::on(
            UrlManager::class,
            UrlManager::EVENT_REGISTER_SITE_URL_RULES,
            function (RegisterUrlRulesEvent $event): void {
                $event->rules['robots.txt'] = 'agent-ready/robots/index';
                $event->rules['llms.txt'] = 'agent-ready/llms/index';
                $event->rules['llms-full.txt'] = 'agent-ready/llms/full';
                $event->rules['auth.md'] = 'agent-ready/well-known/auth-md';
                $event->rules['.well-known/api-catalog'] = 'agent-ready/well-known/api-catalog';
                $event->rules['.well-known/mcp.json'] = 'agent-ready/well-known/mcp';
                $event->rules['.well-known/mcp/server-card.json'] = 'agent-ready/well-known/mcp-server-card';
                $event->rules['.well-known/agent-skills/index.json'] = 'agent-ready/well-known/skills-index';
                $event->rules['.well-known/agent-skills/<skill:[\w\-]+>.json'] = 'agent-ready/well-known/skill';
                $event->rules['.well-known/oauth-authorization-server'] = 'agent-ready/well-known/oauth-as';
                $event->rules['.well-known/oauth-protected-resource'] = 'agent-ready/well-known/oauth-pr';
                $event->rules['.well-known/http-message-signatures-directory'] = 'agent-ready/well-known/bot-auth';
                $event->rules['<uri:.+>.md'] = 'agent-ready/markdown/serve';
            }
        );
    }

    private function registerCpRoutes(): void
    {
        Event::on(
            UrlManager::class,
            UrlManager::EVENT_REGISTER_CP_URL_RULES,
            function (RegisterUrlRulesEvent $event): void {
                $event->rules['agent-ready'] = 'agent-ready/dashboard/index';
                $event->rules['agent-ready/recheck'] = 'agent-ready/dashboard/recheck';
                $event->rules['agent-ready/toggle'] = 'agent-ready/dashboard/toggle';
                $event->rules['agent-ready/settings'] = 'agent-ready/settings/index';
                $event->rules['agent-ready/settings/save'] = 'agent-ready/settings/save';
                $event->rules['agent-ready/settings/<tab:[\w\-]+>'] = 'agent-ready/settings/index';
                $event->rules['agent-ready/preview/<endpoint:[\w\-]+>'] = 'agent-ready/dashboard/preview';
            }
        );
    }

    private function registerResponseFilters(): void
    {
        Event::on(
            Response::class,
            Response::EVENT_BEFORE_SEND,
            function (Event $event): void {
                /** @var Response $response */
                $response = $event->sender;
                $request = Craft::$app->getRequest();
                if ($request->getIsCpRequest() || $request->getIsConsoleRequest()) {
                    return;
                }
                if ($this->getSettings()->markdownNegotiationEnabled && $this->markdown->clientPrefersMarkdown()) {
                    $this->markdown->negotiate($response, $request->getPathInfo());
                    return;
                }
                if ($this->getSettings()->linkHeadersEnabled) {
                    $this->linkHeader->apply($response);
                }
            }
        );
    }

    private function registerCacheInvalidation(): void
    {
        Event::on(
            Elements::class,
            Elements::EVENT_AFTER_SAVE_ELEMENT,
            function (ElementEvent $event): void {
                $element = $event->element;
                $this->llms->invalidateCache($element);
                $this->markdown->invalidateCache($element);
            }
        );
    }
}
