<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 3.0 - 2012 02 22
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class ThemesSwitcherExtensionPointProvider extends ExtensionPointProvider
{
    function __construct()
    {
        parent::__construct('ThemesSwitcher');
    }

	public function menus(): ModuleMenus
	{
		return new ModuleMenus([
			new ThemesSwitcherModuleMiniMenu()
		]);
	}

	public function css_files(): ModuleCssFiles
	{
		$module_css_files = new ModuleCssFiles();
		$module_css_files->adding_always_displayed_file('themesswitcher_mini.css');
		return $module_css_files;
	}
}
?>
