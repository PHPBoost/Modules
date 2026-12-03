<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 4.0 - 2013 08 04
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class ServerStatusExtensionPointProvider extends ExtensionPointProvider
{
	public function __construct()
	{
		parent::__construct('ServerStatus');
	}

	public function commands(): CLICommandsList
	{
		return new CLICommandsList(['check-servers-status' => 'CLIServerStatusCheckServersStatusCommand']);
	}

	public function css_files(): ModuleCssFiles
	{
		$module_css_files = new ModuleCssFiles();
		$module_css_files->adding_running_module_displayed_file('ServerStatus.css');
		$module_css_files->adding_always_displayed_file('ServerStatus_mini.css');
		return $module_css_files;
	}

	public function menus(): ModuleMenus
	{
		return new ModuleMenus([new ServerStatusModuleMiniMenu()]);
	}

	public function tree_links(): ServerStatusTreeLinks
	{
		return new ServerStatusTreeLinks();
	}

	public function url_mappings(): UrlMappings
	{
		return new UrlMappings([new DispatcherUrlMapping('/ServerStatus/index.php')]);
	}
}
?>
