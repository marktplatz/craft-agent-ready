<?php

namespace marktplatz\agentready\controllers;

use marktplatz\agentready\AgentReady;
use craft\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class MarkdownController extends Controller
{
    protected array|bool|int $allowAnonymous = true;
    public $enableCsrfValidation = false;

    public function actionServe(string $uri = ''): Response
    {
        if (!AgentReady::$plugin->getSettings()->markdownUrlFallbackEnabled) {
            throw new NotFoundHttpException();
        }

        $entry = AgentReady::$plugin->markdown->findEntryByUri($uri);
        if ($entry === null) {
            throw new NotFoundHttpException("No entry for {$uri}.md");
        }

        $response = $this->response;
        $response->format = Response::FORMAT_RAW;
        $response->headers->set('Content-Type', 'text/markdown; charset=utf-8');
        $response->headers->set('Cache-Control', 'public, max-age=3600');
        $response->data = AgentReady::$plugin->markdown->entryToMarkdown($entry);

        return $response;
    }
}
