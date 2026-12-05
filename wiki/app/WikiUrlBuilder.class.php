<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 4.0 - 2014 02 02
 * @author      xela <xela@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 */

class WikiUrlBuilder
{
    private static string $dispatcher = '/wiki';

    public static function configuration() : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/admin/config');
    }

    public static function manage() : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/manage/');
    }

    public static function display_category(int $id, string $rewrited_name, int|string $page = 1, int|string $subcategories_page = 1) : Url
    {
        $category = $id > 0 ? $id . '-' . $rewrited_name . '/' : '';
        $page = $page !== 1 || $subcategories_page !== 1 ? $page . '/' : '';
        $subcategories_page = $subcategories_page !== 1 ? $subcategories_page . '/' : '';
        return DispatchManager::get_url(self::$dispatcher, '/' . $category . $page . $subcategories_page);
    }

    public static function display_tag(string $rewrited_name, int|string $page = 1) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/tag/' . $rewrited_name . '/' . $page);
    }

    public static function display_pending(int|string $page = 1) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/pending/' . $page);
    }

    public static function display_member_items(?int $user_id = null, int|string $page = 1) : Url
    {
        $page = $page !== 1 ? $page . '/' : '';
        return DispatchManager::get_url(self::$dispatcher, '/member/' . $user_id . '/' . $page);
    }

    public static function add(?int $id_category = null) : Url
    {
        $id_category = !empty($id_category) ? $id_category . '/' : '';
        return DispatchManager::get_url(self::$dispatcher, '/add/' . $id_category);
    }

    public static function history(int $id) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/history/');
    }

    public static function archive(int $id, int $content_id) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/archive/' . $content_id . '/');
    }

    public static function edit(int $id) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/edit/');
    }

    public static function duplicate(int $id) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/duplicate/');
    }

    public static function delete(int $id, int $content_id) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/delete/' . $content_id . '/?' . 'token=' . AppContext::get_session()->get_token());
    }

    public static function delete_content(int $id, int $content_id) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/delete/' . $content_id . '/?' . 'token=' . AppContext::get_session()->get_token());
    }

    public static function restore(int $id, int $content_id) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/restore/' . $content_id . '/?' . 'token=' . AppContext::get_session()->get_token());
    }

    public static function display(int $id_category, string $rewrited_name_category, int $id, string $rewrited_title) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id_category . '-' . $rewrited_name_category . '/' . $id . '-' . $rewrited_title . '/');
    }

    public static function display_comments(int $id_category, string $rewrited_name_category, int $id, string $rewrited_title) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $id_category . '-' . $rewrited_name_category . '/' . $id . '-' . $rewrited_title . '/#comments-list');
    }

    public static function reorder_items(int $id_category, string $rewrited_name) : Url
    {
        $category = $id_category > 0 ? $id_category . '-' . $rewrited_name . '/' : '';
        return DispatchManager::get_url(self::$dispatcher, '/reorder/' . $category);
    }

    public static function explorer() : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/explorer/');
    }

    public static function overview() : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/overview/');
    }

    public static function track_item(int $item_id) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $item_id . '/track/');
    }

    public static function untrack_item(int $item_id) : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/' . $item_id . '/untrack/');
    }

    public static function tracked_member_items(int $user_id, int|string $page = 1) : Url
    {
        $page = $page !== 1 ? $page . '/' : '';
        return DispatchManager::get_url(self::$dispatcher, '/tracked/' . $user_id . '/' . $page);
    }

    public static function home() : Url
    {
        return DispatchManager::get_url(self::$dispatcher, '/');
    }
}
?>
