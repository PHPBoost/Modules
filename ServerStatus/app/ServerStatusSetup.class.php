<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 4.0 - 2013 08 04
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class ServerStatusSetup extends DefaultModuleSetup
{
	public function upgrade($installed_version): string
	{
		return '6.1.0';
	}

	public function uninstall(): void
	{
		ConfigManager::delete('serverstatus', 'config');
	}
}
?>
