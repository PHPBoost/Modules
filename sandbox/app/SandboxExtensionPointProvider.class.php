<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 02
 * @since       PHPBoost 3.0 - 2013 02 12
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
*/

class SandboxExtensionPointProvider extends ModuleExtensionPointProvider
{
    public function css_files(): ModuleCssFiles
    {
        $module_css_files = parent::css_files();
        if ($module_css_files)
        {
            $module_css_files->adding_always_displayed_file('/templates/__default__/theme/icoboost/icoboost.css');
        }
        return $module_css_files;
    }

	public function js_files(): ModuleJsFiles
	{
		$js_file = new ModuleJsFiles();
		$js_file->adding_running_module_displayed_file('sandbox.menu.js');
		return $js_file;
	}
}
?>
