<?php

namespace marktplatz\agentready\console\controllers;

use marktplatz\agentready\AgentReady;
use Craft;
use craft\console\Controller;
use yii\console\ExitCode;

class LlmsController extends Controller
{
    public function actionRefresh(): int
    {
        \yii\caching\TagDependency::invalidate(Craft::$app->getCache(), ['agent-ready:llms']);
        AgentReady::$plugin->llms->generate();
        if (AgentReady::$plugin->getSettings()->llmsFullEnabled) {
            AgentReady::$plugin->llms->generateFull();
        }
        $this->stdout("llms.txt cache refreshed.\n", \yii\helpers\Console::FG_GREEN);
        return ExitCode::OK;
    }
}
