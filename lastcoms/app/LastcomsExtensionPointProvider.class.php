<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Geoffrey ROGUELON <liaght@gmail.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 3.0 - 2009 07 26
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class LastcomsExtensionPointProvider extends ExtensionPointProvider
{
    function __construct()
    {
        parent::__construct('lastcoms');
    }

    public function menus(): ModuleMenus
    {
        return new ModuleMenus([new LastcomsModuleMiniMenu()]);
    }

    public function css_files(): ModuleCssFiles
    {
        $module_css_files = new ModuleCssFiles();
        $module_css_files->adding_always_displayed_file('lastcoms_mini.css');
        return $module_css_files;
    }

	public function url_mappings(): UrlMappings
	{
		return new UrlMappings([new DispatcherUrlMapping('/lastcoms/index.php')]);
	}
}
?>
