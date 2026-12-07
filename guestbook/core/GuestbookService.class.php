<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 07
 * @since       PHPBoost 3.0 - 2012 11 30
*/

class GuestbookService
{
	private static DBQuerier $db_querier;

	public static function __static(): void
	{
		self::$db_querier = PersistenceContext::get_querier();
	}

	public static function count(string $condition = ''): int
	{
		return self::$db_querier->count(GuestbookSetup::$guestbook_table, $condition);
	}

	public static function add(GuestbookItem $message): int
	{
		$result = self::$db_querier->insert(GuestbookSetup::$guestbook_table, $message->get_properties());

		return $result->get_last_inserted_id();
	}

	public static function update(GuestbookItem $message): void
	{
		self::$db_querier->update(GuestbookSetup::$guestbook_table, $message->get_properties(), 'WHERE id=:id', ['id' => $message->get_id()]);
	}

	public static function delete(int $id): void
	{
		self::$db_querier->delete(GuestbookSetup::$guestbook_table, 'WHERE id=:id', ['id' => $id]);
	}

	public static function get_item(int $id): GuestbookItem
	{
		$row = self::$db_querier->select_single_row_query('
            SELECT member.*, guestbook.*, guestbook.login as glogin
            FROM ' . GuestbookSetup::$guestbook_table . ' guestbook
            LEFT JOIN ' . DB_TABLE_MEMBER . ' member ON member.user_id = guestbook.user_id
            WHERE guestbook.id=:id
            ', [
                'id' => $id
            ]
        );

		$message = new GuestbookItem();
		$message->set_properties($row);
		return $message;
	}

	public static function get_last_message_timestamp_from_user(int $user_id): ?int
	{
		return self::$db_querier->get_column_value(GuestbookSetup::$guestbook_table, 'MAX(timestamp) as timestamp', 'WHERE user_id=:user_id', [
			'user_id' => $user_id
		]);
	}
}
?>
