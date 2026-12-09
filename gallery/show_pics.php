<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Regis VIARRE <crowkait@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 09
 * @since       PHPBoost 1.2 - 2005 08 12
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

define('PATH_TO_ROOT', is_dir(__DIR__ . '/../../modules') ? '../..' : '..');

require_once(PATH_TO_ROOT . '/kernel/begin.php');
require_once(ModulesManager::get_module_path('gallery') . '/gallery_begin.php');
require_once(PATH_TO_ROOT . '/kernel/header_no_display.php');
$request = AppContext::get_request();
$id_category = $request->get_getint('cat', Category::ROOT_CATEGORY);

$g_idpics = $request->get_getint('id', 0);

if (!empty($g_idpics))
{
	//Category authorization level.
	if (!CategoriesAuthorizationsService::check_authorizations($id_category)->read())
	{
		$error_controller = PHPBoostErrors::user_not_authorized();
		DispatchManager::redirect($error_controller);
	}

	//Update the view count.
	PersistenceContext::get_querier()->inject("UPDATE " . GallerySetup::$gallery_table . " SET views = views + 1 WHERE id_category = :id_category AND id = :id", ['id_category' => $id_category, 'id' => $g_idpics]);

	try
    {
		$path = PersistenceContext::get_querier()->get_column_value(GallerySetup::$gallery_table, 'path', 'WHERE id_category = :id_category AND id = :id' . (AppContext::get_current_user()->check_level(User::ADMINISTRATOR_LEVEL) ? '' : ' AND aprob = 1'), ['id_category' => $id_category, 'id' => $g_idpics]);
	}
    catch (RowNotFoundException $e)
    {
		$error_controller = PHPBoostErrors::unexisting_page();
		DispatchManager::redirect($error_controller);
	}

	$Gallery = new Gallery();

	$image_args = $Gallery->Arg_pics('pics/' . $path);
	if ($image_args === null)
    {
		die($Gallery->get_error());
    }

	list($width_s, $height_s, $weight_s, $ext) = $image_args;
	$Gallery->Send_header($ext); //Header image.
	if ($Gallery->get_error() != '')
    {
		die($Gallery->get_error());
    }
	$Gallery->incrust_pics('pics/' . $path); //Apply the logo.
}
else
{
	die(LangLoader::get_message('gallery.no.random.item', 'common', 'gallery')); //Invalid image parameters.
}

require_once(PATH_TO_ROOT . '/kernel/footer_no_display.php');

?>
