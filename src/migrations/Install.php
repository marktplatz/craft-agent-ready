<?php

namespace marktplatz\agentready\migrations;

use craft\db\Migration;

class Install extends Migration
{
    public function safeUp(): bool
    {
        // No database tables required — settings live in project.yaml.
        return true;
    }

    public function safeDown(): bool
    {
        return true;
    }
}
