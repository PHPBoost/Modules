<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 28
 * @since       PHPBoost 6.0 - 2022 11 18
 */

class WikiService
{
    private static DBQuerier $db_querier;
    protected static string $module_id = 'wiki';

    private static mixed $categories_manager;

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
        return self::$db_querier->count(WikiSetup::$wiki_articles_table, $condition, $parameters);
    }

    /**
     * Count active items number.
     * @param string $condition (optional) : Restriction to apply to the list of items
     * @param array $parameters (optional) : parameters to apply to the list of items
     */
    public static function count_active(string $condition = '', array $parameters = []): int
    {
        $actives = self::$db_querier->select('
            SELECT i.*, c.*, member.*
            FROM ' . WikiSetup::$wiki_articles_table . ' i
            LEFT JOIN ' . WikiSetup::$wiki_contents_table . ' c ON c.item_id = i.id
            LEFT JOIN ' . DB_TABLE_MEMBER . ' member ON member.user_id = c.author_user_id
            ' . $condition
            , $parameters
        );

        return $actives->get_rows_count();
    }

    /**
     * Create a new entry in the database table.
     * @param WikiItem $item : new WikiItem
     */
    public static function add(WikiItem $item): int
    {
        $result = self::$db_querier->insert(WikiSetup::$wiki_articles_table, $item->get_properties());

        return $result->get_last_inserted_id();
    }

    public static function get_last_content_id(): array
    {
        $result = self::$db_querier->select_single_row_query('SELECT MAX(content_id) FROM ' . WikiSetup::$wiki_contents_table);
        return $result;
    }

    /**
     * Create a new item content.
     * @param WikiItemContent $content new WikiItemContent
     */
    public static function add_content(WikiItemContent $content): int
    {
        $result = self::$db_querier->insert(WikiSetup::$wiki_contents_table, $content->get_properties());

        return $result->get_last_inserted_id();
    }

    /**
     * Update an entry.
     * @param WikiItem $item : WikiItem to update
     */
    public static function update(WikiItem $item): void
    {
        self::$db_querier->update(WikiSetup::$wiki_articles_table, $item->get_properties(), 'WHERE id=:id', ['id' => $item->get_id()]);
    }

    /**
     * Update an entry.
     * @param WikiItemContent $item_content : WikiItemContent to update
     */
    public static function update_content(WikiItemContent $item_content): void
    {
        self::$db_querier->update(WikiSetup::$wiki_contents_table, $item_content->get_properties(), 'WHERE content_id=:id', ['id' => $item_content->get_content_id()]);
    }

    /**
     * Update the position of an item.
     * @param int $id : id of the item to update
     * @param int $position : new item position
     */
    public static function update_position(int $id, int $position): void
    {
        self::$db_querier->update(WikiSetup::$wiki_articles_table, ['i_order' => $position], 'WHERE id=:id', ['id' => $id]);
    }

    public static function update_views_number(WikiItem $item): void
    {
        self::$db_querier->update(WikiSetup::$wiki_articles_table, ['views_number' => $item->get_views_number()], 'WHERE id=:id', ['id' => $item->get_id()]);
    }

    /**
     * Delete an entry with all ite contents.
     */
    public static function delete(int $id, int $content_id = 0): void
    {
        if (AppContext::get_current_user()->is_readonly())
        {
            $controller = PHPBoostErrors::user_in_read_only();
            DispatchManager::redirect($controller);
        }

        if ($content_id)
        {
            self::$db_querier->delete(WikiSetup::$wiki_contents_table, 'WHERE item_id = :id AND content_id = :content_id AND active_content = 0', ['id' => $id, 'content_id' => $content_id]);
            return;
        }
        self::$db_querier->delete(WikiSetup::$wiki_contents_table, 'WHERE item_id = :id', ['id' => $id]);
        self::$db_querier->delete(WikiSetup::$wiki_articles_table, 'WHERE id=:id', ['id' => $id]);

        self::$db_querier->delete(DB_TABLE_EVENTS, 'WHERE module=:module AND id_in_module=:id', ['module' => 'wiki', 'id' => $id]);

        self::delete_tracked_item($id);

        CommentsService::delete_comments_topic_module('wiki', $id);
        KeywordsService::get_keywords_manager()->delete_relations($id);
        NotationService::delete_notes_id_in_module('wiki', $id);
    }

    /**
     * Restore a content of an entry.
     */
    public static function restore_content(int $id, string $content_id): void
    {
        if (AppContext::get_current_user()->is_readonly())
        {
            $controller = PHPBoostErrors::user_in_read_only();
            DispatchManager::redirect($controller);
        }
        self::$db_querier->update(WikiSetup::$wiki_contents_table, ['active_content' => '1'], 'WHERE item_id = :id AND content_id = :content_id', ['id' => $id, 'content_id' => $content_id]);
    }

    /**
     * Return the item with all its properties from its id.
     * @param int $id Item identifier
     */
    public static function get_item(int $id): WikiItem
    {
        $row = self::$db_querier->select_single_row_query('
            SELECT i.*, c.*, member.*, notes.average_notes, notes.notes_number, note.note
            FROM ' . WikiSetup::$wiki_articles_table .' i
            LEFT JOIN ' . WikiSetup::$wiki_contents_table . ' c ON c.item_id = i.id
            LEFT JOIN ' . DB_TABLE_MEMBER . ' member ON member.user_id = c.author_user_id
            LEFT JOIN ' . DB_TABLE_AVERAGE_NOTES . ' notes ON notes.id_in_module = i.id AND notes.module_name = :module_id
            LEFT JOIN ' . DB_TABLE_NOTE . ' note ON note.id_in_module = i.id AND note.module_name = :module_id AND note.user_id = :current_user_id
            WHERE i.id = :id AND i.id = c.item_id AND c.active_content = 1
            ', [
                'module_id'       => self::$module_id,
                'id'              => $id,
                'current_user_id' => AppContext::get_current_user()->get_id()
            ]
        );

        $item = new WikiItem();
        $item->set_properties($row);
        return $item;
    }

    public static function get_item_content(int $item_id): array
    {
        $content_items = [];

        $result = self::$db_querier->select('
            SELECT *
            FROM ' . WikiSetup::$wiki_articles_table .' i
            LEFT JOIN ' . WikiSetup::$wiki_contents_table . ' c ON c.item_id = i.id
            LEFT JOIN ' . DB_TABLE_MEMBER . ' member ON member.user_id = c.author_user_id
            LEFT JOIN ' . DB_TABLE_AVERAGE_NOTES . ' notes ON notes.id_in_module = i.id AND notes.module_name = :module_id
            LEFT JOIN ' . DB_TABLE_NOTE . ' note ON note.id_in_module = i.id AND note.module_name = :module_id AND note.user_id = :current_user_id
            WHERE c.item_id = :id
            ', [
                'module_id'       => self::$module_id,
                'id'              => $item_id,
                'current_user_id' => AppContext::get_current_user()->get_id()
            ]
        );

        while ($row = $result->fetch()) {
            $content_item = new WikiItemContent();
            $content_item->set_properties($row);
            $content_items[$content_item->get_content_id()] = $content_item;
        }
        $result->dispose();

        return $content_items;
    }

    /**
     * Return the item with all its properties from its id.
     * @param int $id Item identifier
     */
    public static function get_item_archive(int $id, int $content_id): WikiItem
    {
        $row = self::$db_querier->select_single_row_query('
            SELECT i.*, c.*, member.*, notes.average_notes, notes.notes_number, note.note
            FROM ' . WikiSetup::$wiki_articles_table .' i
            LEFT JOIN ' . WikiSetup::$wiki_contents_table . ' c ON c.item_id = i.id
            LEFT JOIN ' . DB_TABLE_MEMBER . ' member ON member.user_id = c.author_user_id
            LEFT JOIN ' . DB_TABLE_AVERAGE_NOTES . ' notes ON notes.id_in_module = i.id AND notes.module_name = :module_id
            LEFT JOIN ' . DB_TABLE_NOTE . ' note ON note.id_in_module = i.id AND note.module_name = :module_id AND note.user_id = :current_user_id
            WHERE i.id = :id AND i.id = c.item_id AND c.content_id = :content_id
            ', [
                'module_id'       => self::$module_id,
                'id'              => $id,
                'content_id'      => $content_id,
                'current_user_id' => AppContext::get_current_user()->get_id()
            ]
        );

        $item = new WikiItem();
        $item->set_properties($row);
        return $item;
    }

    public static function get_initial_content(int $id): WikiItemContent
    {
        $result = self::$db_querier->select('
            SELECT i.*, c.*, member.*, notes.average_notes, notes.notes_number, note.note
            FROM ' . WikiSetup::$wiki_articles_table .' i
            LEFT JOIN ' . WikiSetup::$wiki_contents_table . ' c ON c.item_id = i.id
            LEFT JOIN ' . DB_TABLE_MEMBER . ' member ON member.user_id = c.author_user_id
            LEFT JOIN ' . DB_TABLE_AVERAGE_NOTES . ' notes ON notes.id_in_module = i.id AND notes.module_name = :module_id
            LEFT JOIN ' . DB_TABLE_NOTE . ' note ON note.id_in_module = i.id AND note.module_name = :module_id AND note.user_id = :current_user_id
            WHERE i.id = :id AND i.id = c.item_id
            ', [
                'module_id'       => self::$module_id,
                'id'              => $id,
                'current_user_id' => AppContext::get_current_user()->get_id()
            ]
        );

        $all_content_ids = [];
        while ($row = $result->fetch())
        {
            $all_content_ids[] = $row['content_id'];
        }

        $row = self::$db_querier->select_single_row_query('
            SELECT i.*, c.*, member.*, notes.average_notes, notes.notes_number, note.note
            FROM ' . WikiSetup::$wiki_articles_table .' i
            LEFT JOIN ' . WikiSetup::$wiki_contents_table . ' c ON c.item_id = i.id
            LEFT JOIN ' . DB_TABLE_MEMBER . ' member ON member.user_id = c.author_user_id
            LEFT JOIN ' . DB_TABLE_AVERAGE_NOTES . ' notes ON notes.id_in_module = i.id AND notes.module_name = :module_id
            LEFT JOIN ' . DB_TABLE_NOTE . ' note ON note.id_in_module = i.id AND note.module_name = :module_id AND note.user_id = :current_user_id
            WHERE i.id = :id AND i.id = c.item_id AND c.content_id = :content_id
            ', [
                'module_id'       => self::$module_id,
                'id'              => $id,
                'content_id'      => min($all_content_ids),
                'current_user_id' => AppContext::get_current_user()->get_id()
            ]
        );

        $content_item = new WikiItemContent();
        $content_item->set_properties($row);
        return $content_item;
    }

    /**
     * track an item.
     * @param int $item_id id of the item
     * @param int $user_id id of the user who track the item
     */
    public static function track_item(int $item_id, int $user_id): int
    {
        $result = self::$db_querier->insert(WikiSetup::$wiki_favorites_table, [
            'track_item_id' => $item_id,
            'track_user_id' => $user_id
        ]);
        return $result->get_last_inserted_id();
    }

    /**
     * untrack an item.
     * @param int $item_id id of the item
     * @param int $user_id id of the user who untrack the item
     */
    public static function untrack_item(int $item_id, int $user_id): void
    {
        self::$db_querier->delete(WikiSetup::$wiki_favorites_table, 'WHERE track_item_id = :item_id AND track_user_id = :user_id', [
            'item_id' => $item_id,
            'user_id' => $user_id
        ]);
    }

    /**
     * delete all tracked item when delete main item.
     * @param int $item_id id of the item
     */
    public static function delete_tracked_item(int $item_id): void
    {
        self::$db_querier->delete(WikiSetup::$wiki_favorites_table, 'WHERE track_item_id = :track_item_id', [
            'track_item_id' => $item_id
        ]);
    }

    public static function get_tracked_items(int $id): array
    {
        $result = self::$db_querier->select('
            SELECT f.*
            FROM ' . WikiSetup::$wiki_favorites_table . ' f
            '
        );

        $all_tracked_ids = [];
        while ($row = $result->fetch())
        {
            if($row['track_item_id'] == $id)
            {
                $all_tracked_ids[] = [$row['track_item_id'], $row['track_user_id']];
            }
        }
        return $all_tracked_ids;
    }

    public static function get_categories_manager(): mixed
    {
        if (self::$categories_manager === null)
        {
            $categories_items_parameters = new CategoriesItemsParameters();
            $categories_items_parameters->set_table_name_contains_items(WikiSetup::$wiki_articles_table);
            self::$categories_manager = new WikiCategoriesManager(WikiCategoriesCache::load(), $categories_items_parameters);
            self::$categories_manager->get_categories_items_parameters()->set_field_name_id_category('id_category');
        }
        return self::$categories_manager;
    }

    public static function clear_cache(): void
    {
        Feed::clear_cache('wiki');
        KeywordsCache::invalidate();
        WikiCache::invalidate();
        CategoriesService::get_categories_manager('wiki')->regenerate_cache();
    }
}
?>
