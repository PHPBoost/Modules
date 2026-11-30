<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 6.0 - 2021 10 22
* @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class HistoryConfig extends AbstractConfigData
{
	const HISTORY_TOPICS_DISABLED = 'history_topics_disabled';
	const DISABLED_MODULES        = 'disabled_modules';
	const LOG_RETENTION_PERIOD    = 'log_retention_period';

	public function get_history_topics_disabled(): array
	{
		return $this->get_property(self::HISTORY_TOPICS_DISABLED);
	}

	public function set_history_topics_disabled(array $topics): void
	{
		$this->set_property(self::HISTORY_TOPICS_DISABLED, $topics);
	}

	public function get_disabled_modules(): array
	{
		return $this->get_property(self::DISABLED_MODULES);
	}

	public function set_disabled_modules(array $modules): void
	{
		$this->set_property(self::DISABLED_MODULES, $modules);
	}

	public function get_log_retention_period(): int
	{
		return $this->get_property(self::LOG_RETENTION_PERIOD);
	}

	public function set_log_retention_period(int $value): void
	{
		$this->set_property(self::LOG_RETENTION_PERIOD, $value);
	}

	public function get_default_values(): array
	{
		return [
			self::HISTORY_TOPICS_DISABLED => [],
			self::DISABLED_MODULES        => [],
			self::LOG_RETENTION_PERIOD    => 31557600
		];
	}

	/**
	 * Returns the configuration.
	 * @return HistoryConfig
	 */
	public static function load(): HistoryConfig
	{
		return ConfigManager::load(self::class, 'history', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('history', self::load(), 'config');
	}
}
?>
