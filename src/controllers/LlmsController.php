<?php

namespace marktplatz\agentready\controllers;

use marktplatz\agentready\AgentReady;
use craft\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class LlmsController extends Controller
{
    protected array|bool|int $allowAnonymous = true;
    public $enableCsrfValidation = false;

    public function actionIndex(): Response
    {
        if (!AgentReady::$plugin->getSettings()->llmsEnabled) {
            throw new NotFoundHttpException();
        }
        return $this->raw(AgentReady::$plugin->llms->generate());
    }

    public function actionFull(): Response
    {
        if (!AgentReady::$plugin->getSettings()->llmsFullEnabled) {
            throw new NotFoundHttpException();
        }
        return $this->raw(AgentReady::$plugin->llms->generateFull());
    }

    private function raw(string $body): Response
    {
        $response = $this->response;
        $response->format = Response::FORMAT_RAW;
        $response->headers->set('Content-Type', 'text/plain; charset=utf-8');
        $response->headers->set('Cache-Control', 'public, max-age=3600');
        $response->data = $body;
        return $response;
    }
}
