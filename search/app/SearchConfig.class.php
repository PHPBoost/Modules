<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Loic ROUCHON <horn@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 3.0 - 2010 04 10
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SearchConfig extends AbstractConfigData
{
	const weightings             = 'weightings';
	const nb_results_per_page    = '_nb_results_per_page';
	const cache_lifetime         = 'cache_lifetime';
	const cache_max_uses         = 'cache_max_uses';
	const unauthorized_providers = 'unauthorized_providers';

	const AUTHORIZATIONS = 'authorizations';

	/**
	 * Returns the search providers weighting
	 * @return SearchWeightings
	 */
	public function get_weightings(): SearchWeightings
	{
		return SearchWeightings::load($this->get_property(self::weightings));
	}

	/**
	 * Sets the search providers weighting
	 * @param SearchWeightings
	 */
	public function set_weightings(SearchWeightings $search_weightings): void
	{
		$this->set_property(self::weightings, $search_weightings->get_weightings());
	}

	/**
	 * Returns all the search providers weighting sorted by localized name
	 * @return string[] The sorted search providers weighting
	 */
	public function get_weightings_sorted_by_localized_name(): array
	{
		$modules_weighting = self::get_weightings()->get_modules_weighting();
		$weightings_sorted_by_localized_name = [];

		foreach (ModulesManager::get_activated_modules_map_sorted_by_localized_name() as $id => $module)
		{
			if (in_array($module->get_id(), array_keys($modules_weighting)))
            {
				$weightings_sorted_by_localized_name[$module->get_id()] = $modules_weighting[$module->get_id()];
            }
		}

		return $weightings_sorted_by_localized_name;
	}

	/**
	 * Returns the number of result per page to display
	 * @return int the number of result per page to display
	 */
	public function get_nb_results_per_page(): int
	{
		return $this->get_property(self::nb_results_per_page);
	}

	/**
	 * Sets the number of result per page to display
	 * @param int $nb_results_per_page the number of result per page to display
	 */
	public function set_nb_results_per_page(int $nb_results_per_page): void
	{
		$this->set_property(self::nb_results_per_page, $nb_results_per_page);
	}

	/**
	 * Returns the cache lifetime in minutes
	 * @return int the cache lifetime in minutes
	 */
	public function get_cache_lifetime(): int
	{
		return $this->get_property(self::cache_lifetime);
	}

	/**
	 * Sets the cache lifetime in minutes
	 * @param int $cache_lifetime the cache lifetime in minutes
	 */
	public function set_cache_lifetime(int $cache_lifetime): void
	{
		$this->set_property(self::cache_lifetime, $cache_lifetime);
	}

	/**
	 * Returns the cache lifetime in minutes
	 * @return int the cache lifetime in minutes
	 */
	public function get_cache_max_uses(): int
	{
		return $this->get_property(self::cache_max_uses);
	}

	/**
	 * Sets the cache max uses
	 * @param int $cache_max_uses the cache max uses
	 */
	public function set_cache_max_uses(int $cache_max_uses): void
	{
		$this->set_property(self::cache_max_uses, $cache_max_uses);
	}

	/**
	 * Returns the unauthorized search providers ids
	 * @return string[] The unauthorized search providers ids
	 */
	public function get_unauthorized_providers(): array
	{
		return $this->get_property(self::unauthorized_providers);
	}

	/**
	 * Sets the unauthorized search providers
	 * @param string[] $unauthorized_providers The unauthorized search providers ids
	 */
	public function set_unauthorized_providers(array $unauthorized_providers): void
	{
		$this->set_property(self::unauthorized_providers, $unauthorized_providers);
	}

	/**
	 * Returns all the unauthorized search providers ids (unauthorized in search config and module not authorized for reading)
	 * @return string[] The unauthorized search providers ids
	 */
	public function get_all_unauthorized_providers(): array
	{
		$modules_without_read_authorization[] = [];

		foreach (ModulesManager::get_activated_modules_map_sorted_by_localized_name() as $id => $module)
		{
			$authorizations_class = TextHelper::ucfirst($module->get_id()) . 'AuthorizationsService';
			if (ClassLoader::is_class_registered_and_valid($authorizations_class) && method_exists($authorizations_class, 'check_authorizations') && method_exists($authorizations_class, 'read') && !$authorizations_class::check_authorizations()->read())
				$modules_without_read_authorization[] = $module->get_id();
		}

		return array_merge($this->get_property(self::unauthorized_providers), $modules_without_read_authorization);
	}

	/**
	 * Returns the authorizations of the module
	 * @return string[] The authorizations
	 */
	public function get_authorizations(): array
	{
		return $this->get_property(self::AUTHORIZATIONS);
	}

	/**
	 * Sets the authorizations of the module
	 * @param string[] $array The authorizations
	 */
	public function set_authorizations(array $array): void
	{
		$this->set_property(self::AUTHORIZATIONS, $array);
	}

	public function get_default_values(): array
	{
		return [
			self::weightings             => [],
			self::nb_results_per_page    => 15,
			self::cache_lifetime         => 30,
			self::cache_max_uses         => 200,
			self::unauthorized_providers => [],
			self::AUTHORIZATIONS         => ['r-1' => 1, 'r0' => 1, 'r1' => 1]
		];
	}

	/**
	 * Returns the configuration.
	 * @return SearchConfig
	 */
	public static function load(): self
	{
		return ConfigManager::load(self::class, 'search', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('search', self::load(), 'config');
	}
}
?>
