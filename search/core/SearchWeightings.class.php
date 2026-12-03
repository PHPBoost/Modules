<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 3.0 - 2012 02 20
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SearchWeightings
{
	const DEFAULT_WEIGHTING = 1;

	private array $weightings = [];

	public function get_modules_weighting()
	{
		$weighting = [];
		$provider_service = AppContext::get_extension_provider_service();
		foreach ($provider_service->get_providers(SearchableExtensionPoint::EXTENSION_POINT) as $module_id => $provider)
		{
			if ($provider->get_extension_point(SearchableExtensionPoint::EXTENSION_POINT) !== false)
            {
				$weighting[$module_id] = $this->get_module_weighting($module_id);
            }
		}
		return $weighting;
	}

	public function get_module_weighting(string $module_id): int
	{
		if ($this->module_weighting_exists($module_id))
		{
			return $this->weightings[$module_id];
		}
		return self::DEFAULT_WEIGHTING;
	}

	public function add_module_weighting(string $module_id, string $weighting): void
	{
		$this->weightings[$module_id] = $weighting;
	}

	private function module_weighting_exists(string $module_id): bool
	{
		return array_key_exists($module_id, $this->weightings);
	}

	public function set_weightings(array $weightings): void
	{
		$this->weightings = $weightings;
	}

	public function get_weightings(): array
	{
		return $this->weightings;
	}

	public static function load(array $weightings): self
	{
		$search_weightings = new self();
		$search_weightings->set_weightings($weightings);
		return $search_weightings;
	}
}
?>
