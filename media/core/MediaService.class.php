<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 4.0 - 2015 02 04
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class MediaService
{
	private static DBQuerier $db_querier;

	public static function __static(): void
	{
		self::$db_querier = PersistenceContext::get_querier();
	}

	/**
	 * Count items number.
	 * @param string $condition (optional) : Restriction to apply to the list of items
	 */
	public static function count(string $condition = '',array  $parameters = []): int
	{
		return self::$db_querier->count(MediaSetup::$media_table, $condition, $parameters);
	}
}
?>
