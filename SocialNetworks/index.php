<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 5.1 - 2018 01 05
 */

define('PATH_TO_ROOT', is_dir(__DIR__ . '/../../modules') ? '../..' : '..');

require_once PATH_TO_ROOT . '/kernel/init.php';

$url_controller_mappers = [
    new UrlControllerMapper('AdminSocialNetworksConfigController', '`^(?:/admin)?(?:/config)?/?$`'),
    new UrlControllerMapper('SocialNetworksAjaxChangeSharingContentDisplayController', '`^/config/change_display/?$`'),
];

DispatchManager::dispatch($url_controller_mappers);
