<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @version     PHPBoost 6.1 - last update: 2026 11 29
 * @since       PHPBoost 4.0 - 2014 09 02
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class FaqUrlBuilder
{
	private static string $dispatcher = '/faq';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config');
	}

	public static function manage(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/manage/');
	}

	public static function display_category(int $id, string $rewrited_name, int|string $subcategories_page = 1): Url
	{
		$category = $id > 0 ? $id . '-' . $rewrited_name . '/' : '';
		$subcategories_page = $subcategories_page !== 1 ? $subcategories_page . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/' . $category . $subcategories_page);
	}

	public static function reorder_items(int $id_category, string $rewrited_name): Url
	{
		$category = $id_category > 0 ? $id_category . '-' . $rewrited_name . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/reorder/' . $category);
	}

	public static function display_pending_items(): Url
	{
		$config = FaqConfig::load();
		return DispatchManager::get_url(self::$dispatcher, '/pending/');
	}

	public static function add(?int $id_category = null): Url
	{
		$id_category = !empty($id_category) ? $id_category . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/add/' . $id_category);
	}

	public static function edit(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/edit/');
	}

	public static function duplicate(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/duplicate/');
	}

	public static function delete(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/delete/?' . 'token=' . AppContext::get_session()->get_token());
	}

	public static function display(int $id_category, string $rewrited_name_category, int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id_category . '-' . $rewrited_name_category . '/#question' . $id);
	}

	public static function ajax_delete(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/ajax_delete/');
	}

	public static function home(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/');
	}
}
?>
