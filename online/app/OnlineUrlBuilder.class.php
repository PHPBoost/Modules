<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 3.0 - 2012 01 30
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class OnlineUrlBuilder
{
	private static string $dispatcher = '/online';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config/');
	}

	public static function home(int|string $page = ''): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $page);
	}
}
?>
