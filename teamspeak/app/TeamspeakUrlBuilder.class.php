<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 4.1 - 2014 09 24
*/

class TeamspeakUrlBuilder
{
	private static string $dispatcher = '/teamspeak';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config/');
	}

	public static function refresh_viewer(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/ajax_refresh_viewer/');
	}

    public static function home(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/');
	}
}
?>
