<?php

namespace marktplatz\agentready\controllers;

use marktplatz\agentready\AgentReady;
use craft\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class WellKnownController extends Controller
{
    protected array|bool|int $allowAnonymous = true;
    public $enableCsrfValidation = false;

    public function actionApiCatalog(): Response
    {
        $this->requireEnabled(AgentReady::$plugin->getSettings()->apiCatalogEnabled);
        return $this->json(AgentReady::$plugin->apiCatalog->build(), 'application/linkset+json');
    }

    public function actionMcp(): Response
    {
        $this->requireEnabled(AgentReady::$plugin->getSettings()->mcpEnabled);
        return $this->json(AgentReady::$plugin->mcp->buildLegacyMcpJson());
    }

    public function actionMcpServerCard(): Response
    {
        $this->requireEnabled(AgentReady::$plugin->getSettings()->mcpEnabled);
        return $this->json(AgentReady::$plugin->mcp->buildServerCard());
    }

    public function actionSkillsIndex(): Response
    {
        $this->requireEnabled(AgentReady::$plugin->getSettings()->agentSkillsEnabled);
        return $this->json(AgentReady::$plugin->agentSkills->buildIndex());
    }

    public function actionSkill(string $skill): Response
    {
        $this->requireEnabled(AgentReady::$plugin->getSettings()->agentSkillsEnabled);
        $payload = AgentReady::$plugin->agentSkills->buildSkill($skill);
        if ($payload === null) {
            throw new NotFoundHttpException("Skill {$skill} not found.");
        }
        return $this->json($payload);
    }

    public function actionOauthAs(): Response
    {
        return $this->serveOauth(AgentReady::$plugin->oauthDiscovery->resolveAuthorizationServer());
    }

    public function actionOauthPr(): Response
    {
        return $this->serveOauth(AgentReady::$plugin->oauthDiscovery->resolveProtectedResource());
    }

    public function actionBotAuth(): Response
    {
        $jwks = AgentReady::$plugin->botAuth->getJwks();
        if ($jwks === null) {
            throw new NotFoundHttpException();
        }
        return $this->json($jwks, 'application/jwk-set+json');
    }

    public function actionAuthMd(): Response
    {
        $settings = AgentReady::$plugin->getSettings();
        $this->requireEnabled($settings->authMdEnabled);

        $response = $this->response;
        $response->format = Response::FORMAT_RAW;
        $response->headers->set('Content-Type', 'text/markdown; charset=utf-8');
        $response->headers->set('Cache-Control', 'public, max-age=3600');
        $response->data = $settings->authMdContent;
        return $response;
    }

    private function serveOauth(?array $resolved): Response
    {
        if ($resolved === null) {
            throw new NotFoundHttpException();
        }
        if ($resolved['kind'] === 'redirect') {
            return $this->redirect($resolved['payload'], 302);
        }
        return $this->json($resolved['payload']);
    }

    private function requireEnabled(bool $flag): void
    {
        if (!$flag) {
            throw new NotFoundHttpException();
        }
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function json(array $payload, string $contentType = 'application/json'): Response
    {
        $response = $this->response;
        $response->format = Response::FORMAT_RAW;
        $response->headers->set('Content-Type', "{$contentType}; charset=utf-8");
        $response->headers->set('Cache-Control', 'public, max-age=3600');
        $response->data = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        return $response;
    }
}
