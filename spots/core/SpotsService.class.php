<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 6.0 - 2021 08 22
*/

class SpotsService
{
	private static DBQuerier $db_querier;
	protected static string $module_id = 'spots';

	public static function __static(): void
	{
		self::$db_querier = PersistenceContext::get_querier();
	}

    /** Check if gmap is activated and configured */
	public static function is_gmap_enabled(): bool
	{
		return
            ModulesManager::is_module_activated('GoogleMaps')
            && (
                !empty(GoogleMapsConfig::load()->get_api_key())
                && !empty(GoogleMapsConfig::load()->get_default_marker_latitude())
                && !empty(GoogleMapsConfig::load()->get_default_marker_longitude())
            )
        ;
	}

    /**
	 * Count items number.
	 * @param string $condition (optional) : Restriction to apply to the list of items
	 */
	public static function count(string $condition = '', array $parameters = []): int
	{
		return self::$db_querier->count(SpotsSetup::$spots_table, $condition, $parameters);
	}

    /**
	 * Create a new entry in the database table.
	 * @param SpotsItem $item : new SpotsItem
	 */
	public static function add(SpotsItem $item): int
	{
		$result = self::$db_querier->insert(SpotsSetup::$spots_table, $item->get_properties());

		return $result->get_last_inserted_id();
	}

    /**
	 * Update an entry.
	 * @param SpotsItem $item : Item to update
	 */
	public static function update(SpotsItem $item): void
	{
		self::$db_querier->update(SpotsSetup::$spots_table, $item->get_properties(), 'WHERE id=:id', ['id' => $item->get_id()]);
	}

    /**
	 * Update the number of views of an item.
	 * @param SpotsItem $item : SpotsItem to update
	 */
	public static function update_views_number(SpotsItem $item): void
	{
		self::$db_querier->update(SpotsSetup::$spots_table, ['views_number' => $item->get_views_number()], 'WHERE id=:id', ['id' => $item->get_id()]);
	}

    /**
	 * Update the number of visits of an website.
	 * @param SpotsItem $item : SpotsItem to update
	 */
	public static function update_visits_number(SpotsItem $item): void
	{
		self::$db_querier->update(SpotsSetup::$spots_table, ['visits_number' => $item->get_visits_number()], 'WHERE id=:id', ['id' => $item->get_id()]);
	}

    /**
	 * Delete an entry.
	 */
	public static function delete(int $id): void
	{
		if (AppContext::get_current_user()->is_readonly())
        {
            $controller = PHPBoostErrors::user_in_read_only();
            DispatchManager::redirect($controller);
        }
			self::$db_querier->delete(SpotsSetup::$spots_table, 'WHERE id=:id', ['id' => $id]);

			self::$db_querier->delete(DB_TABLE_EVENTS, 'WHERE module=:module AND id_in_module=:id', ['module' => 'spots', 'id' => $id]);
	}

    /**
	 * Return the properties of an item.
	 */
	public static function get_item(int $id): SpotsItem
	{
		$row = self::$db_querier->select_single_row_query('
            SELECT ' . self::$module_id . '.*, member.*
            FROM ' . SpotsSetup::$spots_table . ' ' . self::$module_id . '
            LEFT JOIN ' . DB_TABLE_MEMBER . ' member ON member.user_id = ' . self::$module_id . '.author_user_id
            WHERE ' . self::$module_id . '.id=:id
            ', [
                'id'              => $id,
                'current_user_id' => AppContext::get_current_user()->get_id()
            ]
        );

		$item = new SpotsItem();
		$item->set_properties($row);
		return $item;
	}

	public static function clear_cache(): void
	{
		Feed::clear_cache('spots');
		CategoriesService::get_categories_manager('spots')->regenerate_cache();
	}
}
?>
