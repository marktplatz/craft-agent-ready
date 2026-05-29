<?php

namespace marktplatz\agentready\controllers;

use marktplatz\agentready\AgentReady;
use marktplatz\agentready\assets\dashboard\DashboardAsset;
use Craft;
use craft\helpers\UrlHelper;
use craft\web\Controller;
use yii\web\BadRequestHttpException;
use yii\web\Response;

class DashboardController extends Controller
{
    public function actionIndex(): Response
    {
        $this->requireCpRequest();
        $this->requirePermission('accessPlugin-agent-ready');

        Craft::$app->getView()->registerAssetBundle(DashboardAsset::class);

        return $this->renderTemplate('agent-ready/_cp/dashboard', [
            'report' => AgentReady::$plugin->diagnostics->getReport(),
            'siteUrl' => Craft::$app->getSites()->getPrimarySite()->getBaseUrl(),
            'externalCheckUrl' => 'https://isitagentready.com/?url=' . urlencode((string)Craft::$app->getSites()->getPrimarySite()->getBaseUrl()),
        ]);
    }

    public function actionRecheck(): Response
    {
        $this->requireCpRequest();
        $this->requireAcceptsJson();
        $this->requirePermission('accessPlugin-agent-ready');

        return $this->asJson(AgentReady::$plugin->diagnostics->getReport());
    }

    public function actionToggle(): Response
    {
        $this->requireCpRequest();
        $this->requirePostRequest();
        $this->requireAcceptsJson();
        $this->requirePermission('accessPlugin-agent-ready');

        $request = $this->request;
        $feature = (string) $request->getRequiredBodyParam('feature');
        $enabled = (bool) $request->getRequiredBodyParam('enabled');

        if (!AgentReady::$plugin->diagnostics->toggleFeature($feature, $enabled)) {
            throw new BadRequestHttpException("Unknown feature: {$feature}");
        }

        return $this->asJson([
            'success' => true,
            'report' => AgentReady::$plugin->diagnostics->getReport(),
        ]);
    }

    public function actionPreview(string $endpoint): Response
    {
        $this->requireCpRequest();
        $this->requirePermission('accessPlugin-agent-ready');

        $map = [
            'robots' => '/robots.txt',
            'llms' => '/llms.txt',
            'llms-full' => '/llms-full.txt',
            'api-catalog' => '/.well-known/api-catalog',
            'mcp' => '/.well-known/mcp/server-card.json',
            'agent-skills' => '/.well-known/agent-skills/index.json',
            'auth-md' => '/auth.md',
            'bot-auth' => '/.well-known/http-message-signatures-directory',
            'oauth-as' => '/.well-known/oauth-authorization-server',
            'oauth-pr' => '/.well-known/oauth-protected-resource',
        ];

        $path = $map[$endpoint] ?? null;
        if ($path === null) {
            throw new BadRequestHttpException("Unknown endpoint: {$endpoint}");
        }

        return $this->redirect(UrlHelper::siteUrl(ltrim($path, '/')));
    }
}
