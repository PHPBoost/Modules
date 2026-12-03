<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 4.0 - 2013 08 04
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class ServerStatusUrlBuilder
{
	private static string $dispatcher = '/ServerStatus';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config');
	}

	public static function add_server(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/servers/add/');
	}

	public static function edit_server($id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/servers/'. $id .'/edit/');
	}

	public static function delete_server(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/servers/delete/');
	}

	public static function change_display(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/servers/change_display/');
	}

	public static function servers_management(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/servers/');
	}

	public static function home($param = ''): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $param);
	}
}
?>
