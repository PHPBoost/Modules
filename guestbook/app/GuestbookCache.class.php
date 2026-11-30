<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 3.0 - 2011 02 01
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class GuestbookCache implements CacheData
{
	private $messages = [];

	public function synchronize(): void
    {
		$this->messages = [];
		$items_number_per_page = GuestbookConfig::load()->get_items_per_page();

		$result = PersistenceContext::get_querier()->select('
            SELECT id
            FROM ' . GuestbookSetup::$guestbook_table . ' guestbook
            ORDER BY guestbook.timestamp DESC
            '
        );

		$messages_pages = [];
		$page = $i = 1;
		while ($row = $result->fetch())
		{
			if ($i > ($page * $items_number_per_page))
            {
				$page++;
            }

			$messages_pages[$row['id']] = $page;

			$i++;
		}
		$result->dispose();

		$result = PersistenceContext::get_querier()->select("
            SELECT g.id, g.login, g.content, g.timestamp, m.user_id, m.display_name, m.level, m.user_groups
            FROM " . GuestbookSetup::$guestbook_table . " g
            LEFT JOIN " . DB_TABLE_MEMBER . " m ON m.user_id = g.user_id
            GROUP BY g.id, g.login, g.content, g.timestamp, m.user_id, m.display_name, m.level, m.user_groups
            ORDER BY RAND()
            LIMIT 50
            "
        );

		while ($row = $result->fetch())
		{
			$this->messages[$row['id']] = [
				'id' => $row['id'],
				'content' => strip_tags(FormatingHelper::second_parse($row['content'])),
				'user_id' => $row['user_id'],
				'login' => $row['display_name'] ? $row['display_name'] : $row['login'],
				'level' => $row['level'],
				'user_groups' => $row['user_groups'],
				'timestamp' => $row['timestamp'],
				'page' => $messages_pages[$row['id']]
			];
		}
		$result->dispose();
	}

	public function get_messages(): array
	{
		return $this->messages;
	}

	public function get_message(string $identifier): ?array
	{
		if (isset($this->messages[$identifier]))
		{
			return $this->messages[$identifier];
		}
		return null;
	}

	/**
	 * Loads and returns the messages guestbook cached data.
	 * @return GuestbookCache The cached data
	 */
	public static function load(): GuestbookCache
	{
		return CacheManager::load(self::class, 'guestbook', 'messages');
	}

	/**
	 * Invalidates the current Guestbook messages cached data.
	 */
	public static function invalidate(): void
	{
		CacheManager::invalidate('guestbook', 'messages');
	}
}
?>
