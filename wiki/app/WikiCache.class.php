<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 6.0 - 2022 11 18
 */

class WikiCache implements CacheData
{
    private array $items = [];

    /**
     * {@inheritdoc}
     */
    public function synchronize(): void
    {
        $this->items = [];

        $now = new Date();

        $result = PersistenceContext::get_querier()->select('
            SELECT i.*
            FROM ' . WikiSetup::$wiki_articles_table . ' i
            WHERE (published = 1 OR (published = 2 AND publishing_start_date < :timestamp_now AND (publishing_end_date > :timestamp_now OR publishing_end_date = 0)))
            ORDER BY i_order ASC
            ', [
                'timestamp_now' => $now->get_timestamp()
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

    public function get_item(int $id): ?WikiItem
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
     * Loads and returns the wiki cached data.
     * @return WikiCache The cached data
     */
    public static function load(): self
    {
        return CacheManager::load(self::class, 'wiki', 'minimenu');
    }

    /**
     * Invalidates the current wiki cached data.
     */
    public static function invalidate(): void
    {
        CacheManager::invalidate('wiki', 'minimenu');
    }
}
?>
