<?php

namespace marktplatz\agentready\controllers;

use marktplatz\agentready\AgentReady;
use Craft;
use craft\helpers\UrlHelper;
use craft\web\Controller;
use yii\web\BadRequestHttpException;
use yii\web\Response;

class SettingsController extends Controller
{
    private const TABS = ['discoverability', 'content', 'bot-access', 'capabilities', 'commerce', 'advanced'];

    public function actionIndex(string $tab = 'discoverability'): Response
    {
        $this->requireCpRequest();
        $this->requirePermission('accessPlugin-agent-ready');

        if (!in_array($tab, self::TABS, true)) {
            $tab = 'discoverability';
        }

        return $this->renderTemplate('agent-ready/settings/_index', [
            'plugin' => AgentReady::$plugin,
            'settings' => AgentReady::$plugin->getSettings(),
            'currentTab' => $tab,
            'sections' => $this->getSections(),
        ]);
    }

    public function actionSave(): ?Response
    {
        $this->requireCpRequest();
        $this->requirePostRequest();
        $this->requirePermission('accessPlugin-agent-ready');

        $request = $this->request;
        $tab = (string) $request->getBodyParam('tab', 'discoverability');
        if (!in_array($tab, self::TABS, true)) {
            $tab = 'discoverability';
        }
        $values = $request->getBodyParam('settings', []);
        if (!is_array($values)) {
            throw new BadRequestHttpException('Invalid settings payload.');
        }

        if (isset($values['markdownFieldsCsv'])) {
            $values['markdownFields'] = array_values(array_filter(array_map('trim', explode(',', (string)$values['markdownFieldsCsv']))));
            unset($values['markdownFieldsCsv']);
        }

        // The editable AI-bot table posts as a list of rows plus an
        // "aiBotsSubmitted" marker (always present when the Discoverability tab
        // is saved). We rebuild the user-agent => rule map and replace it
        // wholesale below, so deleting every row clears the list too.
        $botMap = null;
        if ($request->getBodyParam('aiBotsSubmitted')) {
            $botMap = [];
            foreach ((array)($values['aiBotsTable'] ?? []) as $row) {
                $bot = trim((string)($row['bot'] ?? ''));
                if ($bot === '') {
                    continue;
                }
                $botMap[$bot] = (($row['rule'] ?? 'allow') === 'disallow') ? 'disallow' : 'allow';
            }
        }
        unset($values['aiBotsTable']);

        $settings = AgentReady::$plugin->getSettings();
        $existing = $settings->toArray();
        $merged = array_replace_recursive($existing, $values);
        if ($botMap !== null) {
            $merged['aiBots'] = $botMap;
        }

        $settings->setAttributes($merged, false);
        if (!$settings->validate()) {
            Craft::$app->getSession()->setError(Craft::t('agent-ready', 'Could not save settings.'));
            Craft::$app->getUrlManager()->setRouteParams([
                'settings' => $settings,
                'currentTab' => $tab,
            ]);
            return null;
        }

        Craft::$app->getPlugins()->savePluginSettings(AgentReady::$plugin, $settings->toArray());
        Craft::$app->getSession()->setNotice(Craft::t('agent-ready', 'Settings saved.'));

        return $this->redirect(UrlHelper::cpUrl('agent-ready/settings/' . $tab));
    }

    /**
     * @return array<int, array{handle: string, name: string}>
     */
    private function getSections(): array
    {
        $out = [];
        foreach (Craft::$app->getEntries()->getAllSections() as $section) {
            $out[] = ['handle' => $section->handle, 'name' => $section->name];
        }
        return $out;
    }
}
