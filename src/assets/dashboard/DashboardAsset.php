<?php

namespace marktplatz\agentready\assets\dashboard;

use craft\web\AssetBundle;
use craft\web\assets\cp\CpAsset;

class DashboardAsset extends AssetBundle
{
    public function init(): void
    {
        $this->sourcePath = __DIR__ . '/dist';
        $this->depends = [CpAsset::class];
        $this->js = ['dashboard.js'];
        $this->css = ['dashboard.css'];
        parent::init();
    }
}
