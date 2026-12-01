<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      xela <xela@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 6.0 - 2020 05 14
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class PollUrlBuilder extends ItemsUrlBuilder
{
	public static function ajax_send(string $module_id = 'poll'): Url
	{
		return DispatchManager::get_url(self::get_dispatcher($module_id), '/ajax_send/');
	}
}
?>