<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 4.1 - 2014 09 24
 * @author      xela <xela@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class TeamspeakExtensionPointProvider extends ExtensionPointProvider
{
	public function __construct()
	{
		parent::__construct('teamspeak');
	}

	public function css_files(): ModuleCssFiles
	{
		$module_css_files = new ModuleCssFiles();
		$module_css_files->adding_running_module_displayed_file('teamspeak.css');
		$module_css_files->adding_always_displayed_file('teamspeak_mini.css');
		return $module_css_files;
	}

	public function home_page(): DefaultHomePageDisplay
	{
		return new DefaultHomePageDisplay($this->get_id(), TeamspeakHomeController::get_view());
	}

	public function menus(): ModuleMenus
	{
		return new ModuleMenus([new TeamspeakModuleMiniMenu()]);
	}

	public function tree_links(): TeamspeakTreeLinks
	{
		return new TeamspeakTreeLinks();
	}

	public function url_mappings(): UrlMappings
	{
		return new UrlMappings([new DispatcherUrlMapping('/teamspeak/index.php')]);
	}
}
?>
