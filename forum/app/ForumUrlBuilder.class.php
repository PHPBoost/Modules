<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 29
 * @since       PHPBoost 4.1 - 2015 02 25
 * @author      Arnaud GENET <elenwii@phpboost.com>
*/

class ForumUrlBuilder
{
	private static string $dispatcher = '/forum';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config');
	}

	public static function display_category(int $id, string $rewrited_name): Url
	{
		return new Url('/forum/' . url('index.php?id=' . $id, 'cat-' . $id . '-' . $rewrited_name . '.php'));
	}

	public static function display_forum(int $id, string $rewrited_name): Url
	{
		return new Url('/forum/' . url('forum.php?id=' . $id, 'forum-' . $id . '-1-' . $rewrited_name . '.php'));
	}

	public static function manage_ranks(): Url
	{
		return new Url('/forum/admin_ranks.php');
	}

	public static function add_rank(): Url
	{
		return new Url('/forum/admin_ranks_add.php');
	}

	public static function moderation_panel(): Url
	{
		return new Url('/forum/moderation_forum.php');
	}

	public static function display_member_items(): Url
	{
		return new Url('/forum/membermsg.php');
	}

	public static function home(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/');
	}

	public static function show_no_answer(): Url
	{
		return new Url('/forum/noanswer.php');
	}

}
?>
