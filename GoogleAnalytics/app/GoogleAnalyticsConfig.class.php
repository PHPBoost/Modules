<?php
/**
 * This class contains the configuration of the GoogleAnalytics module.
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 3.0 - 2012 12 20
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
*/

class GoogleAnalyticsConfig extends AbstractConfigData
{
	const IDENTIFIER = 'identifier';

	public function get_identifier(): string
	{
		return $this->get_property(self::IDENTIFIER);
	}

	public function set_identifier(string $identifier): void
	{
		$this->set_property(self::IDENTIFIER, $identifier);
	}

	public function get_default_values(): array
	{
		return [
			self::IDENTIFIER => ''
		];
	}

	/**
	 * Returns the configuration.
	 * @return GoogleAnalyticsConfig
	 */
	public static function load(): GoogleAnalyticsConfig
	{
		return ConfigManager::load(self::class, 'GoogleAnalytics', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('GoogleAnalytics', self::load(), 'config');
	}
}
?>
