<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 4.0 - 2015 02 02
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class MediaUrlBuilder
{
	private static string $dispatcher = '/media';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config');
	}

	public static function manage(): Url
	{
		return new Url(PATH_TO_ROOT. '/media/moderation_media.php');
	}

	public static function display_category(int $id, string $rewrited_name, int|string $page = 1, int|string $subcategories_page = 1): Url
	{
		$page = $page !== 1 || $subcategories_page !== 1 ? '&p=' . $page : '';
		return new Url(PATH_TO_ROOT. '/media/' . url('media.php?cat=' . $id . $page, 'media-0-' . $id . ($page > 1 ? '-' . $page : '') . '-' . $rewrited_name . '.php'));
	}

	public static function add(?int $id_category = null): Url
	{
		return new Url(PATH_TO_ROOT. '/media/media_action.php');
	}

	public static function home(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/');
	}
}
?>
