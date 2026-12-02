<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 4.1 - 2015 02 12
 */

define('PATH_TO_ROOT', is_dir(__DIR__ . '/../../modules') ? '../..' : '..');

require_once PATH_TO_ROOT . '/kernel/init.php';

$url_controller_mappers = [
    //Config
    //new UrlControllerMapper('AdminGalleryConfigController', '`^/admin(?:/config)?/?$`'),

    //Categories
    new UrlControllerMapper('DefaultCategoriesManagementController', '`^/categories/?$`'),
    new UrlControllerMapper('DefaultCategoriesFormController', '`^/categories/add/?$`'),
    new UrlControllerMapper('DefaultCategoriesFormController', '`^/categories/([0-9]+)/edit/?$`', ['id']),
    new UrlControllerMapper('DefaultDeleteCategoryController', '`^/categories/([0-9]+)/delete/?$`', ['id']),

    new UrlControllerMapper('GalleryDisplayCategoryController', '`^/([0-9]+)-([a-z0-9-_]+)/?$`', ['cat', 'rewrited_name']),
    new UrlControllerMapper('GalleryDisplayCategoryController', '`^/?$`'),
];
DispatchManager::dispatch($url_controller_mappers);
