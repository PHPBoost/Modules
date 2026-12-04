<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      xela <xela@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 5.0 - 2017 02 24
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class StatsUrlBuilder
{
	private static string $dispatcher = '/stats';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config');
	}

	public static function home(string $section = '', int $year = 0, int $month = 0, int $day = 0): Url
	{
		$section = !empty($section) ? $section . '/' : '';
		$year = $year > 0 ? $year . '/' : '';
		$month = $month > 0 ? $month . '/' : '';
		$day = $day > 0 ? $day . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/' . $section . $year . $month . $day);
	}

	public static function table(string $section = '', int|string $page = 1): Url
	{
		$section = !empty($section) ? $section . '/' : '';
		$page = $page > 1 ? 'table/' . $page . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/' . $section . $page);
	}

	public static function display_themes_graph(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/graphs/themes');
	}

	public static function display_sex_graph(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/graphs/sex');
	}

	public static function display_visits_year_graph(int $year = 0): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/graphs/visits/year/' . $year);
	}

	public static function display_visits_month_graph(int $year = 0, int $month = 0): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/graphs/visits/month/' . $year . ($month ? '/' . $month : ''));
	}

	public static function display_pages_year_graph(int $year = 0): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/graphs/pages/year/' . $year);
	}

	public static function display_pages_month_graph(int $year = 0, int $month = 0): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/graphs/pages/month/' . $year . ($month ? '/' . $month : ''));
	}

	public static function display_browsers_graph(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/graphs/browsers');
	}

	public static function display_os_graph(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/graphs/os');
	}

	public static function display_langs_graph(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/graphs/langs');
	}

	public static function display_bots_graph(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/graphs/bots');
	}
}
?>
