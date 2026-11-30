<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 5.0 - 2017 03 26
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class GoogleMapsUrlBuilder
{
	private static string $dispatcher = '/GoogleMaps';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config/');
	}
}
?>
