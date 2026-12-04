<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 4.0 - 2013 06 26
* @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class StatsConfig extends AbstractConfigData
{
	const AUTHORIZATIONS = 'authorizations';
	const ITEMS_PER_PAGE = 'items_per_page';

	public function get_items_per_page(): int
	{
		return $this->get_property(self::ITEMS_PER_PAGE);
	}

	public function set_items_per_page(int $number): void
	{
		$this->set_property(self::ITEMS_PER_PAGE, $number);
	}

	public function get_authorizations(): array
	{
		return $this->get_property(self::AUTHORIZATIONS);
	}

	public function set_authorizations(array $array): void
	{
		$this->set_property(self::AUTHORIZATIONS, $array);
	}

	public function get_default_values(): array
	{
		return [
			self::ITEMS_PER_PAGE => 15,
			self::AUTHORIZATIONS => ['r0' => 1, 'r1' => 1]
		];
	}

	/**
	 * Returns the configuration.
	 * @return StatsConfig
	 */
	public static function load(): self
	{
		return ConfigManager::load(self::class, 'stats', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('stats', self::load(), 'config');
	}
}
?>
