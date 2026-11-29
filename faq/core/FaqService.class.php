<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 29
 * @since       PHPBoost 4.0 - 2014 09 02
 * @author      Mipel <mipel@phpboost.com>
*/

class FaqService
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
	public static function count(string $condition = '', array $parameters = []): int
	{
		return self::$db_querier->count(FaqSetup::$faq_table, $condition, $parameters);
	}

	/**
	 * Create a new entry in the database table.
	 * @param FaqItem $item : new FaqItem
	 */
	public static function add(FaqItem $item): int
	{
		$result = self::$db_querier->insert(FaqSetup::$faq_table, $item->get_properties());

		return $result->get_last_inserted_id();
	}

	/**
	 * Update an entry.
	 * @param FaqItem $item : FaqItem to update
	 */
	public static function update(FaqItem $item): void
	{
		self::$db_querier->update(FaqSetup::$faq_table, $item->get_properties(), 'WHERE id=:id', ['id' => $item->get_id()]);
	}

	/**
	 * Delete an entry.
	 * @param int $id Item identifier
	 */
	public static function delete(int $id): void
	{
		if (AppContext::get_current_user()->is_readonly())
		{
			$controller = PHPBoostErrors::user_in_read_only();
			DispatchManager::redirect($controller);
		}

		self::$db_querier->delete(FaqSetup::$faq_table, 'WHERE id=:id', ['id' => $id]);

		self::$db_querier->delete(DB_TABLE_EVENTS, 'WHERE module=:module AND id_in_module=:id', ['module' => 'faq', 'id' => $id]);
	}

	/**
	 * Return the item with all its properties from its id.
	 * @param int $id Item identifier
	 */
	public static function get_item(int $id): FaqItem
	{
		$row = self::$db_querier->select_single_row_query('
            SELECT *
            FROM ' . FaqSetup::$faq_table . ' faq
            LEFT JOIN ' . DB_TABLE_MEMBER . ' member ON member.user_id = faq.author_user_id
            WHERE faq.id=:id
            ', [
                'id' => $id
            ]
        );

		$item = new FaqItem();
		$item->set_properties($row);
		return $item;
	}

	public static function clear_cache(): void
	{
		Feed::clear_cache('faq');
		FaqCache::invalidate();
		FaqCategoriesCache::invalidate();
	}

	/**
	 * Update the position of a question.
	 * @param int $id_question : id of the question to update
	 * @param int $position : new question position
	 */
	public static function update_position(int $id_question, int $position): void
	{
		self::$db_querier->update(FaqSetup::$faq_table, ['q_order' => $position], 'WHERE id=:id', ['id' => $id_question]);
	}
}
?>
