<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 29
 * @since       PHPBoost 4.0 - 2014 09 02
* @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class FaqCache implements CacheData
{
	private array $items = [];
	private array $categories = [];

	public function synchronize(): void
    {
		$this->items = $this->categories = [];

		$result = PersistenceContext::get_querier()->select('
			SELECT id, id_category, title
			FROM ' . FaqSetup::$faq_table . ' faq
			WHERE approved = 1
			ORDER BY RAND()
			LIMIT 50
            '
		);

		while ($row = $result->fetch())
		{
			$this->categories[] = $row['id_category'];

			$this->items[$row['id_category']][] = [
				'id' => $row['id'],
				'title' => $row['title']
			];
		}
		$result->dispose();
	}

	public function get_items(): array
	{
		return $this->items;
	}

	public function get_category_items(int $id_category): array
	{
		return $this->items[$id_category];
	}

	public function get_categories(): array
	{
		return $this->categories;
	}

	/**
	 * Loads and returns the faq cached data.
	 * @return FaqCache The cached data
	 */
	public static function load(): FaqCache
	{
		return CacheManager::load(self::class, 'module', 'faq');
	}

	/**
	 * Invalidates the current faq cached data.
	 */
	public static function invalidate(): void
	{
		CacheManager::invalidate('module', 'faq');
	}
}
?>
