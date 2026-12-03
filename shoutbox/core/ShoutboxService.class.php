<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 4.1 - 2014 10 15
*/

class ShoutboxService
{
	private static DBQuerier $db_querier;

	public static function __static(): void
	{
		self::$db_querier = PersistenceContext::get_querier();
	}

	public static function count(string $condition = ''): int
	{
		return self::$db_querier->count(ShoutboxSetup::$shoutbox_table, $condition);
	}

	public static function add(ShoutboxItem $message): int
	{
		$result = self::$db_querier->insert(ShoutboxSetup::$shoutbox_table, $message->get_properties());

		return $result->get_last_inserted_id();
	}

	public static function update(ShoutboxItem $message): void
	{
		self::$db_querier->update(ShoutboxSetup::$shoutbox_table, $message->get_properties(), 'WHERE id=:id', ['id' => $message->get_id()]);
	}

	public static function delete(int $id): void
	{
		self::$db_querier->delete(ShoutboxSetup::$shoutbox_table, 'WHERE id=:id', ['id' => $id]);
	}

	public static function get_item(int $id): ShoutboxItem
	{
		$row = self::$db_querier->select_single_row_query('
            SELECT member.*, shoutbox.*
            FROM ' . ShoutboxSetup::$shoutbox_table . ' shoutbox
            LEFT JOIN ' . DB_TABLE_MEMBER . ' member ON member.user_id = shoutbox.user_id
            WHERE shoutbox.id=:id
            ', [
                'id' => $id
            ]
        );

		$message = new ShoutboxItem();
		$message->set_properties($row);
		return $message;
	}

	public static function get_last_message_timestamp_from_user(int $user_id): ?string
	{
		return self::$db_querier->get_column_value(ShoutboxSetup::$shoutbox_table, 'MAX(timestamp) as timestamp', 'WHERE user_id=:user_id', [
			'user_id' => $user_id
		]);
	}
}
?>
