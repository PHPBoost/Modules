<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 3.0 - 2011 08 29
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 */

define('PATH_TO_ROOT', is_dir(__DIR__ . '/../../modules') ? '../..' : '..');

require_once PATH_TO_ROOT . '/kernel/init.php';

$url_controller_mappers = [
    new UrlControllerMapper('AdminCustomizeInterfaceController', '`^/admin/interface(?:/([A-Za-z0-9-_]+))?/?$`', ['theme']),
    new UrlControllerMapper('AdminCustomizeFaviconController', '`^/admin/favicon/?$`'),
    new UrlControllerMapper('AdminCustomizeEditorCSSFilesController', '`^/admin/editor/css(?:/([A-Za-z0-9-_]+))?/?(.+)?/?$`', ['id_theme', 'file_name']),
    new UrlControllerMapper('AdminCustomizeEditorTPLFilesController', '`^/admin/editor/tpl(?:/([A-Za-z0-9-_]+))?/?(.+)?/?$`', ['id_theme', 'file_name']),
];
DispatchManager::dispatch($url_controller_mappers);
