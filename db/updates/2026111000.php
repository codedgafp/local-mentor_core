<?php

defined('MOODLE_INTERNAL') || die();

$plugin = 'local_staticpage';

mtrace("Suppression du plugin '$plugin' s'il est encore enregistré");

list($type, $name) = explode('_', $plugin, 2);

$plugininfo = \core_plugin_manager::instance()->get_plugin_info($plugin);
if ($plugininfo) {
    mtrace("Désinstallation automatique du plugin : $plugin");
    uninstall_plugin($type, $name);
} else {
    mtrace("Plugin $plugin non enregistré, rien à faire.");
}
