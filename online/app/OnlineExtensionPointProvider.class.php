<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 3.0 - 2011 09 19
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      xela <xela@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class OnlineExtensionPointProvider extends ExtensionPointProvider
{
	public function __construct()
	{
		parent::__construct('online');
	}

	public function css_files(): ModuleCssFiles
	{
		$module_css_files = new ModuleCssFiles();
		$module_css_files->adding_running_module_displayed_file('online.css');
		$module_css_files->adding_always_displayed_file('online_mini.css');
		return $module_css_files;
	}

	public function home_page(): DefaultHomePageDisplay
	{
		return new DefaultHomePageDisplay($this->get_id(), OnlineHomeController::get_view());
	}

	public function menus(): ModuleMenus
	{
		return new ModuleMenus([new OnlineModuleMiniMenu()]);
	}

	public function tree_links(): OnlineTreeLinks
	{
		return new OnlineTreeLinks();
	}

	public function url_mappings(): UrlMappings
	{
		return new UrlMappings([new DispatcherUrlMapping('/online/index.php')]);
	}
}
?>
