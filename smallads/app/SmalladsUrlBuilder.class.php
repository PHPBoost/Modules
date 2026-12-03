<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 5.0 - 2016 02 02
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SmalladsUrlBuilder
{

	private static string $dispatcher = '/smallads';

    // Administration
	public static function categories_configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/display/');
	}

	public static function items_configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/items/');
	}

	public static function mini_configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/mini/');
	}

	public static function usage_terms_configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/terms/');
	}

	public static function display_category(int $id, string $rewrited_name): Url
	{
		$category = $id > 0 ? $id . '-' . $rewrited_name .'/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/' . $category);
	}

    // Items

	public static function manage_items(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/manage/');
	}

	public static function print_item(int $id_smallad, string $rewrited_title): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/print/' . $id_smallad . '-' . $rewrited_title . '/');
	}

	public static function add_item(?int $id_category = null): Url
	{
		$id_category = !empty($id_category) ? $id_category . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/add/' . $id_category);
	}

	public static function edit_item(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/edit/');
	}

	public static function duplicate_item(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/duplicate/');
	}

	public static function delete_item(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/delete/?' . 'token=' . AppContext::get_session()->get_token());
	}

	public static function display(int $id_category, string $rewrited_name_category, int $id_smallad, string $rewrited_title): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id_category . '-' . $rewrited_name_category . '/' . $id_smallad . '-' .$rewrited_title . '/');
	}

	public static function display_items_comments(int $id_category, string $rewrited_name_category, int $id_smallad, string $rewrited_title): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id_category . '-' . $rewrited_name_category . '/' . $id_smallad . '-' . $rewrited_title . '/#comments-list');
	}

	public static function display_pending_items(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/pending/');
	}

	public static function archived_items(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/archives/');
	}

	public static function display_tag(string $rewrited_name): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/tag/'. $rewrited_name);
	}

	public static function display_member_items(?int $user_id = null, int|string $page = 1): Url
	{
		$page = $page !== 1 ? $page . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/member/' . $user_id. '/'  . $page);
	}

	public static function usage_terms(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/terms/');
	}

	public static function home(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/');
	}
}
?>
