<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 5.0 - 2017 02 24
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SearchUrlBuilder
{
	private static string $dispatcher = '/search';

	public static function documentation(): Url
	{
		return new Url(ModulesManager::get_module('search')->get_configuration()->get_documentation());
	}
}
?>
