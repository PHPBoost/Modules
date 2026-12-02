<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 6.0 - 2021 10 30
 */

define('PATH_TO_ROOT', is_dir(__DIR__ . '/../../modules') ? '../..' : '..');

require_once PATH_TO_ROOT . '/kernel/init.php';

$url_controller_mappers = [
    // Configuration
    new UrlControllerMapper('AdminFluxConfigController', '`^/admin(?:/config)?/?$`'),

    // Categories
    new UrlControllerMapper('DefaultCategoriesManagementController', '`^/categories/?$`'),
    new UrlControllerMapper('DefaultCategoriesFormController', '`^/categories/add/?([0-9]+)?/?$`', ['id_parent']),
    new UrlControllerMapper('DefaultCategoriesFormController', '`^/categories/([0-9]+)/edit/?$`', ['id']),
    new UrlControllerMapper('DefaultDeleteCategoryController', '`^/categories/([0-9]+)/delete/?$`', ['id']),

    // Item
    new UrlControllerMapper('FluxItemsManagerController', '`^/manage/?$`'),
    new UrlControllerMapper('FluxItemFormController', '`^/add/?([0-9]+)?/?$`', ['id_category']),
    new UrlControllerMapper('FluxItemFormController', '`^/([0-9]+)/edit/?$`', ['id']),
    new UrlControllerMapper('FluxDeleteItemController', '`^/([0-9]+)/delete/?$`', ['id']),
    new UrlControllerMapper('FluxItemController', '`^/([0-9]+)-([a-z0-9-_]+)/([0-9]+)-([a-z0-9-_]+)?/?$`', ['id_category', 'rewrited_name_category', 'id', 'rewrited_name']),
    new UrlControllerMapper('FluxVisitItemController', '`^/visit/([0-9]+)/?$`', ['id']),
    new UrlControllerMapper('FluxDeadLinkController', '`^/dead_link/([0-9]+)/?$`', ['id']),

    // Contributions
    new UrlControllerMapper('FluxPendingItemsController', '`^/pending(?:/([a-z]+))?/?([a-z]+)?/?([0-9]+)?/?$`', ['field', 'sort', 'page']),
    new UrlControllerMapper('FluxMemberItemsController', '`^/member/([0-9]+)?/?([0-9]+)?/?$`', ['user_id', 'page']),

    // Homepage
    new UrlControllerMapper('FluxCategoryController', '`^(?:/([0-9]+)-([a-z0-9-_]+))?/?([a-z]+)?/?([a-z]+)?/?([0-9]+)?/?([0-9]+)?/?$`', ['id_category', 'rewrited_name', 'field', 'sort', 'page', 'subcategories_page']),
];
DispatchManager::dispatch($url_controller_mappers);
