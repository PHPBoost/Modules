<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 02
 * @since       PHPBoost 5.1 - 2017 09 28
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
*/

class SandboxSetup extends DefaultModuleSetup
{
	public function uninstall(): void
	{
		ConfigManager::delete('sandbox', 'config');
	}
}
?>
