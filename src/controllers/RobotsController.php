<?php

namespace marktplatz\agentready\controllers;

use marktplatz\agentready\AgentReady;
use craft\web\Controller;
use yii\web\Response;

class RobotsController extends Controller
{
    protected array|bool|int $allowAnonymous = true;
    public $enableCsrfValidation = false;

    public function actionIndex(): Response
    {
        if (!AgentReady::$plugin->getSettings()->robotsEnabled) {
            throw new \yii\web\NotFoundHttpException();
        }

        $response = $this->response;
        $response->format = Response::FORMAT_RAW;
        $response->headers->set('Content-Type', 'text/plain; charset=utf-8');
        $response->headers->set('Cache-Control', 'public, max-age=3600');
        $response->data = AgentReady::$plugin->robots->generate();

        return $response;
    }
}
