<?php

namespace marktplatz\agentready\console\controllers;

use marktplatz\agentready\AgentReady;
use craft\console\Controller;
use yii\console\ExitCode;

class CheckController extends Controller
{
    public function actionIndex(): int
    {
        $report = AgentReady::$plugin->diagnostics->getReport();

        $this->stdout(\Craft::t('agent-ready', 'Agent Ready local check') . "\n", \yii\helpers\Console::BOLD);
        $this->stdout(sprintf(\Craft::t('agent-ready', 'Score: {score} / 100', ['score' => $report['total_score']]) . "\n\n"));

        foreach ($report['dimensions'] as $dimension) {
            $line = sprintf(
                "%s (%d/%d pts)\n",
                $dimension['label'],
                $dimension['score'],
                $dimension['max']
            );
            $this->stdout($line, \yii\helpers\Console::FG_CYAN);
            foreach ($dimension['checks'] as $check) {
                $glyph = match ($check['status']) {
                    'ok' => '[OK]',
                    'misconfigured' => '[!! ]',
                    default => '[ - ]',
                };
                $this->stdout(sprintf("  %s %s (%d pts)\n", $glyph, $check['label'], $check['weight']));
            }
            $this->stdout("\n");
        }

        return ExitCode::OK;
    }
}
