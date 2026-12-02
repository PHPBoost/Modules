<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      PaperToss <t0ssp4p3r@gmail.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 5.0 - 2016 04 22
 */

define('PATH_TO_ROOT', is_dir(__DIR__ . '/../../modules') ? '../..' : '..');

require_once PATH_TO_ROOT . '/kernel/init.php';

$url_controller_mappers = [
//Admin
    new UrlControllerMapper('AdminEasyCssThemeController', '`^/admin/theme/?$`'),
    new UrlControllerMapper('AdminEasyCssEditController', '`^/admin/edit/(.+)/(.+)/?$`', ['theme', 'file']),
];
DispatchManager::dispatch($url_controller_mappers);
