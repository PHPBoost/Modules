<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 09
 * @since       PHPBoost 3.0 - 2012 08 25
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class HomeCustomExtensionPointProvider extends ModuleExtensionPointProvider
{
    public function __construct()
    {
        parent::__construct('HomeCustom');
    }

	public function home_page(): DefaultHomePageDisplay
	{
		return new DefaultHomePageDisplay($this->get_id(), HomeCustomHomeController::get_view());
	}

	public function css_files(): ModuleCssFiles
	{
		$module_css_files = new ModuleCssFiles();
		$module_css_files->adding_running_module_displayed_file('HomeCustom.css');
		return $module_css_files;
	}

	public function url_mappings(): UrlMappings
	{
		return new UrlMappings([new DispatcherUrlMapping('/HomeCustom/index.php')]);
	}
}
?>
