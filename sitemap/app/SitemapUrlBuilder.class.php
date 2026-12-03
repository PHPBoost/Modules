<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Loic ROUCHON <horn@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 3.0 - 2009 12 13
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
*/

class SitemapUrlBuilder
{
	private static string $dispatcher = '/sitemap/index.php';

	public static function get_general_config(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config/');
	}

	public static function get_xml_file_generation(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/generate/');
	}

	public static function view_sitemap_xml(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/view/xml/');
	}

	public static function view_sitemap(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/');
	}
}
?>
