<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 3.0 - 2012 05 05
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class OnlineSetup extends DefaultModuleSetup
{
	public function uninstall(): void
	{
		$this->delete_configuration();
	}

	private function delete_configuration(): void
	{
		ConfigManager::delete('online', 'config');
	}
}
?>
