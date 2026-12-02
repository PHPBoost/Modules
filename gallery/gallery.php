<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Regis VIARRE <crowkait@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 1.2 - 2005 08 12
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      mipel <mipel@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

define('PATH_TO_ROOT', is_dir(__DIR__ . '/../../modules') ? '../..' : '..');

require_once(PATH_TO_ROOT . '/kernel/begin.php');
require_once(ModulesManager::get_module_path('gallery') . '/gallery_begin.php');
require_once(PATH_TO_ROOT . '/kernel/header.php');

$imageup = [];
$config = GalleryConfig::load();

$request = AppContext::get_request();
$id_category = $request->get_getint('cat', Category::ROOT_CATEGORY);

$g_idpics = $request->get_getint('id', 0);
$g_del    = $request->get_getint('del', 0);
$g_move   = $request->get_getint('move', 0);
$g_add    = $request->get_getbool('add', false);
$g_page   = $request->get_getint('p', 1);
$g_views  = $request->get_getbool('views', false);
$g_notes  = $request->get_getbool('notes', false);
$sort = $request->get_getvalue('sort', '');
$sort = preg_match('`^(name|date|views|notes|com)_(asc|desc)$`', $sort) ? $sort : '';
$g_sort = !empty($sort) ? 'sort=' . $sort : '';

//Retrieve the sorting mode.
if (preg_match('`([a-z]+)_([a-z]+)`u', $g_sort, $array_match))
{
	$g_type = $array_match[1];
	$g_mode = $array_match[2];
}
else
{
	list($g_type, $g_mode) = ['date', 'desc'];
}

$Gallery = new Gallery();

if (!empty($g_del)) //Delete an image.
{
	if (AppContext::get_current_user()->is_readonly())
	{
		$controller = PHPBoostErrors::user_in_read_only();
		DispatchManager::redirect($controller);
	}

	AppContext::get_session()->csrf_get_protect(); //CSRF protection

	$Gallery->Del_pics($g_del);

	//Regenerate the random picture cache.
	GalleryMiniMenuCache::invalidate();
	GalleryCategoriesCache::invalidate();

	AppContext::get_response()->redirect('/gallery/gallery' . url('.php?cat=' . $id_category, '-' . $id_category . '.php', '&'));
}
elseif (!empty($g_idpics) && $g_move) //Move an image.
{
	if (AppContext::get_current_user()->is_readonly())
	{
		$controller = PHPBoostErrors::user_in_read_only();
		DispatchManager::redirect($controller);
	}

	AppContext::get_session()->csrf_get_protect(); //CSRF protection

	$g_move = max($g_move, 0);
	$Gallery->Move_pics($g_idpics, $g_move);

	//Regenerate the random picture cache.
	GalleryMiniMenuCache::invalidate();
	GalleryCategoriesCache::invalidate();

	AppContext::get_response()->redirect('/gallery/gallery' . url('.php?cat=' . $g_move, '-' . $g_move . '.php', '&'));
}
elseif (isset($_FILES['gallery'])) //Upload
{
	if (AppContext::get_current_user()->is_readonly())
	{
		$controller = PHPBoostErrors::user_in_read_only();
		DispatchManager::redirect($controller);
	}

	//Category authorization level: write access.
	if (!CategoriesAuthorizationsService::check_authorizations($id_category)->write())
	{
		$error_controller = PHPBoostErrors::user_not_authorized();
		DispatchManager::redirect($error_controller);
	}

	//Category authorization level: write access.
	if (!$Gallery->auth_upload_pics(AppContext::get_current_user()->get_id(), AppContext::get_current_user()->get_level()))
    {
		AppContext::get_response()->redirect('/gallery/gallery' . url('.php?add=1&cat=' . $id_category . '&error=upload_limit', '-' . $id_category . '.php?add=1&error=upload_limit', '&') . '#message_helper');
    }

	$dir = 'pics/';

	$authorized_pictures_extensions = FileUploadConfig::load()->get_authorized_picture_extensions();
	$error = '';
	$idpic = 0;
	$id_category_post = $request->get_postint('_cat', 0);
	$name_post = $request->get_postvalue('name', '');

	if (!empty($authorized_pictures_extensions))
	{
		$Upload = new Upload($dir);

		if (!$Upload->file('gallery', '`\.(' . implode('|', array_map('preg_quote', $authorized_pictures_extensions)) . ')+$`iu', Upload::UNIQ_NAME, $config->get_max_weight()))
        {
			$error = $Upload->get_error();
        }
	}
	else
    {
		$error = 'e_upload_invalid_format';
    }

	if ($error != '') //Stop here if an error occurred.
	{
		AppContext::get_response()->redirect(GalleryUrlBuilder::get_link_cat_add($id_category, $error) . '#message_helper');
	}
	else
	{
		$path = $dir . $Upload->get_filename();
		$error = $Upload->check_img($config->get_max_width(), $config->get_max_height(), Upload::DELETE_ON_ERROR);
		if (!empty($error))
        { //Stop here if an error occurred.
			AppContext::get_response()->redirect(GalleryUrlBuilder::get_link_cat_add($id_category,$error) . '#message_helper');
        }
		else
		{
			//Save the image to the database.
			$Gallery->Resize_pics($path);
			if ($Gallery->get_error() != '')
            {
				AppContext::get_response()->redirect(GalleryUrlBuilder::get_link_cat_add($id_category,$Gallery->get_error()) . '#message_helper');
            }

			foreach ($Upload->get_files_parameters() as $parameters)
			{
				$idpic = $Gallery->Add_pics($id_category_post, $name_post, $parameters['path'], AppContext::get_current_user()->get_id());
				if ($Gallery->get_error() != '')
                {
					AppContext::get_response()->redirect(GalleryUrlBuilder::get_link_cat_add($id_category,$Gallery->get_error()) . '#message_helper');
                }
			}

			//Regenerate the random picture cache.
			GalleryMiniMenuCache::invalidate();
			GalleryCategoriesCache::invalidate();
		}
	}

	AppContext::get_response()->redirect(Url::to_absolute('/gallery/gallery' . url('.php?add=1&cat=' . $id_category_post . '&id=' . $idpic, '-' . $id_category_post . '-' . $idpic . '.php?add=1', '&')));
}
elseif ($g_add)
{
	if (AppContext::get_current_user()->is_readonly())
	{
		$controller = PHPBoostErrors::user_in_read_only();
		DispatchManager::redirect($controller);
	}

	$categories = CategoriesService::get_categories_manager('gallery')->get_categories_cache()->get_categories();

	$lang = LangLoader::get_all_langs('gallery');
	$view = new FileTemplate('gallery/gallery_add.tpl');
	$view->add_lang($lang);

	//Category authorization level: write access.
	if (!CategoriesAuthorizationsService::check_authorizations($id_category)->write())
	{
		$error_controller = PHPBoostErrors::user_not_authorized();
		DispatchManager::redirect($error_controller);
	}

	$cat_links = '';
	foreach ($categories as $category)
	{
		if ($category->get_id() != Category::ROOT_CATEGORY && $category->get_id_parent() == $categories[$id_category]->get_id_parent())
        {
			$cat_links .= ' <a href="' . GalleryUrlBuilder::get_link_cat($category->get_id()) . '" class="offload">' . $category->get_name() . '</a> &raquo;';
        }
	}

	//Handle errors.
	$get_error = $request->get_getvalue('error', '');
	$array_error = ['e_upload_invalid_format', 'e_upload_max_weight', 'e_upload_max_dimension', 'e_upload_error', 'e_upload_php_code', 'e_upload_failed_unwritable', 'e_upload_already_exist', 'e_unlink_disabled', 'e_unsupported_format', 'e_unabled_create_pics', 'e_error_resize', 'e_no_graphic_support', 'e_unabled_incrust_logo', 'delete_thumbnails', 'upload_limit'];
	if (in_array($get_error, $array_error))
    {
		$view->put('MESSAGE_HELPER', MessageHelper::display(LangLoader::get_message($get_error, 'errors'), MessageHelper::WARNING));
    }

	$module_data_path = $view->get_pictures_data_path();

	//Display the uploaded picture.
	if (!empty($g_idpics))
	{
		try
        {
			$imageup = PersistenceContext::get_querier()->select_single_row(GallerySetup::$gallery_table, ['id_category', 'name', 'path'], 'WHERE id = :id', ['id' => $g_idpics]);
		}
        catch (RowNotFoundException $e)
        {
			$error_controller = PHPBoostErrors::unexisting_element();
			DispatchManager::redirect($error_controller);
		}

		$view->assign_block_vars('image_up', [
			'NAME'          => stripslashes($imageup['name']),
			'ID'            => $g_idpics,
			'PATH'          => $imageup['path'],
			'ID_CATEGORY'   => $imageup['id_category'],
			'CATEGORY_NAME' => $categories[$imageup['id_category']]->get_name(),
		]);
	}

	//Display the uploaded picture quota.
	$category_authorizations = CategoriesService::get_categories_manager('gallery')->get_heritated_authorizations($id_category, Category::WRITE_AUTHORIZATIONS, Authorizations::AUTH_PARENT_PRIORITY);
	$quota = isset($category_authorizations['r-1']) ? ($category_authorizations['r-1'] != '3') : true;
	if ($quota)
	{
		switch (AppContext::get_current_user()->get_level())
		{
			case 2:
				$l_pics_quota = LangLoader::get_message('common.unlimited', 'common-lang');
                break;
			case 1:
				$l_pics_quota = $config->get_moderator_max_pics_number();
                break;
			default:
				$l_pics_quota = $config->get_member_max_pics_number();
                break;
		}
		$nbr_upload_pics = $Gallery->get_nbr_upload_pics(AppContext::get_current_user()->get_id());

		$view->put_all([
			'CURRENT_ITEMS_NUMBER' => $nbr_upload_pics,
			'MAX_ITEMS_NUMBER'     => $l_pics_quota
		]);
	}

	$search_category_children_options = new SearchCategoryChildrensOptions();
	$search_category_children_options->add_authorizations_bits(Category::WRITE_AUTHORIZATIONS);
	$view->put_all([
		'CATEGORIES_TREE'    => CategoriesService::get_categories_manager('gallery')->get_select_categories_form_field('cat', LangLoader::get_message('common.category', 'common-lang'), $id_category, $search_category_children_options)->display()->render(),
		'MAX_WIDTH'          => $config->get_max_width(),
		'MAX_HEIGHT'         => $config->get_max_height(),
		'ALLOWED_EXTENSIONS' => implode('", "',FileUploadConfig::load()->get_authorized_picture_extensions()),
		'MAX_FILE_SIZE'      => $config->get_max_weight() * 1024,
		'MAX_FILE_SIZE_TEXT' => ($config->get_max_weight() / 1024) . ' ' . LangLoader::get_message('common.unit.megabytes', 'common-lang'),
		'IMG_FORMAT'         => 'JPG, PNG, GIF',

		'U_GALLERY_ACTION_ADD' => GalleryUrlBuilder::get_link_cat_add($id_category,null,AppContext::get_session()->get_token()),
	]);

	$view->display();
}
else
{
	$module = AppContext::get_extension_provider_service()->get_provider('gallery');
	if ($module->has_extension_point(HomePageExtensionPoint::EXTENSION_POINT))
	{
		echo $module->get_extension_point(HomePageExtensionPoint::EXTENSION_POINT)->get_home_page()->get_view()->display();
	}
}

require_once(PATH_TO_ROOT . '/kernel/footer.php');

?>
