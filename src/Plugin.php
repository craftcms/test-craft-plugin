<?php

namespace craft\testcraftplugin;

use craft\base\Plugin as BasePlugin;

/**
 * Test Craft Plugin
 *
 * A throwaway plugin for testing Plugin Store submissions. It doesn't do anything.
 */
class Plugin extends BasePlugin
{
    public string $schemaVersion = '1.0.0';
}
