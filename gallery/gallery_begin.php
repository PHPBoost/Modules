<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Regis VIARRE <crowkait@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 1.6 - 2007 10 18
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

if (defined('PHPBOOST') !== true)
{
	exit;
}

//Build the category tree.
$module_title = LangLoader::get_message('gallery.module.title', 'common', 'gallery');
$Bread_crumb->add($module_title, GalleryUrlBuilder::home());

$id_category = AppContext::get_request()->get_getint('cat', 0);
if (!empty($id_category))
{
	try
    {
		$category = CategoriesService::get_categories_manager('gallery')->get_categories_cache()->get_category($id_category);
	}
    catch (CategoryNotFoundException $e)
    {
		$error_controller = PHPBoostErrors::unexisting_page();
		DispatchManager::redirect($error_controller);
	}
}
else
{
	$category = CategoriesService::get_categories_manager('gallery')->get_categories_cache()->get_category(Category::ROOT_CATEGORY);
}

$parent_categories = array_reverse(CategoriesService::get_categories_manager('gallery')->get_parents($id_category));
foreach ($parent_categories as $cat)
{
	if ($cat->get_id() != Category::ROOT_CATEGORY)
		$Bread_crumb->add($cat->get_name(),GalleryUrlBuilder::get_link_cat($cat->get_id(), $cat->get_rewrited_name()));
}

define('TITLE', $module_title . ($category->get_id() != Category::ROOT_CATEGORY ? ' - ' . $category->get_name() : ''));
if ($category->get_id() != Category::ROOT_CATEGORY)
{
	$Bread_crumb->add($category->get_name(),GalleryUrlBuilder::get_link_cat($category->get_id(), $category->get_rewrited_name()));
}
?>
