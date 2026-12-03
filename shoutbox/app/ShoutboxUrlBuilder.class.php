<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 4.1 - 2014 10 14
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class ShoutboxUrlBuilder
{
	private static string $dispatcher = '/shoutbox';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config');
	}

	public static function home(int|string $page = 1, ?int $id = null): Url
	{
		$page = $page !== 1 ? $page : '';
		$id = $id !== null ? '#sm' . $id : '';
		return DispatchManager::get_url(self::$dispatcher, '/' . $page . $id);
	}

	public static function add(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/add/');
	}

	public static function edit(int $id, int|string $page = 1): Url
	{
		$page = $page !== 1 ? $page : '';
		return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/edit/' . $page);
	}

	public static function delete(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/delete/?token=' . AppContext::get_session()->get_token());
	}

	public static function ajax_add(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/ajax_add/');
	}

	public static function ajax_delete(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/ajax_delete/');
	}

	public static function ajax_refresh(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/ajax_refresh/');
	}
}
?>
