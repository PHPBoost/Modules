<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 6.0 - 2022 10 17
 */

class VideoCache implements CacheData
{
	private array $items = [];

	public function synchronize(): void
    {
		$this->items = [];

		$now = new Date();
		$config = VideoConfig::load();

		$result = PersistenceContext::get_querier()->select('
			SELECT video.*, notes.average_notes, notes.notes_number
			FROM ' . VideoSetup::$video_table . ' video
			LEFT JOIN ' . DB_TABLE_AVERAGE_NOTES . ' notes ON notes.id_in_module = video.id AND notes.module_name = \'video\'
			WHERE (published = 1 OR (published = 2 AND publishing_start_date < :timestamp_now AND (publishing_end_date > :timestamp_now OR publishing_end_date = 0)))
			ORDER BY ' . $config->get_sort_type() . ' DESC
			LIMIT :files_number_in_menu OFFSET 0
            ', [
				'timestamp_now' => $now->get_timestamp(),
				'files_number_in_menu' => (int)$config->get_files_number_in_menu()
            ]
        );

		while ($row = $result->fetch())
		{
			$this->items[$row['id']] = $row;
		}
		$result->dispose();
	}

	public function get_items(): array
	{
		return $this->items;
	}

	public function item_exists(int $id): bool
	{
		return array_key_exists($id, $this->items);
	}

	public function get_item(int $id): ?VideoItem
	{
		if ($this->item_exists($id))
		{
			return $this->items[$id];
		}
		return null;
	}

	public function get_items_number(): int
	{
		return count($this->items);
	}

	/**
	 * Loads and returns the video cached data.
	 * @return VideoCache The cached data
	 */
	public static function load(): self
	{
		return CacheManager::load(self::class, 'video', 'minimenu');
	}

	/**
	 * Invalidates the current video cached data.
	 */
	public static function invalidate(): void
	{
		CacheManager::invalidate('video', 'minimenu');
	}
}
?>
