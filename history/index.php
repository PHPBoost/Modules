<?php
/**
 * @copyright   &copy; 2005-2027 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 26
 * @since       PHPBoost 6.0 - 2021 10 22
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

define('PATH_TO_ROOT', is_dir(__DIR__ . '/../../modules') ? '../..' : '..');

require_once PATH_TO_ROOT . '/kernel/init.php';

$url = AppContext::get_request()->get_getstring('url', '');
if ($url === '' || $url === '/')
{
	AppContext::get_response()->redirect(HistoryUrlBuilder::display_history());
}

$url_controller_mappers = [
    // Configuration
    new UrlControllerMapper('AdminHistoryConfigController', '`^/admin(?:/config)?/?$`'),

    // History
    new UrlControllerMapper('AdminHistoryController', '`^(?:/admin/list)?/?$`')
];
DispatchManager::dispatch($url_controller_mappers);
?>
