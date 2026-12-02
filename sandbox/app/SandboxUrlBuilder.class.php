<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 02
 * @since       PHPBoost 4.1 - 2013 12 17
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SandboxUrlBuilder
{
	private static string$dispatcher = '/sandbox';

	public static function home(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/');
	}

	public static function lang(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/lang/');
	}

	public static function config(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config/');
	}

	public static function admin_builder(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/builder/');
	}

	public static function admin_component(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/component/');
	}

	public static function builder(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/builder');
	}

	public static function component(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/component');
	}

	public static function layout(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/layout');
	}

	public static function bbcode(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/bbcode');
	}

	public static function icons(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/icons');
	}

	public static function menus_content(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/menus/content');
	}

	public static function menus_nav(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/menus/nav');
	}

	public static function table(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/table');
	}

	public static function email(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/email');
	}

	public static function template(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/template');
	}
}
?>
