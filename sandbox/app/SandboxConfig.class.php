<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 02
 * @since       PHPBoost 5.1 - 2017 09 28
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
*/

class SandboxConfig extends AbstractConfigData
{
	const SUPERADMIN_ENABLED = 'superadmin_enabled';
	const SUPERADMIN_NAME    = 'superadmin_name';

	const MENU_OPENING_TYPE = 'menu_opening_type';
	const TOP_MENU 	        = 'top';
	const RIGHT_MENU        = 'right';
	const LEFT_MENU         = 'left';
	const BOTTOM_MENU       = 'bottom';

	const EXPANSION_TYPE = 'expansion_type';
	const OVERLAP        = "overlap";
	const EXPANSION      = 'expand';
	const NO_EXPANSION   = 'none';

	const DISABLED_BODY  = 'disabled_body';
	const PUSHED_CONTENT = 'pushed_content';

	const AUTHORIZATIONS = 'authorizations';

	public function get_superadmin_enabled(): bool
	{
		return $this->get_property(self::SUPERADMIN_ENABLED);
	}

	public function set_superadmin_enabled(bool $superadmin_enabled): void
	{
		$this->set_property(self::SUPERADMIN_ENABLED, $superadmin_enabled);
	}


	public function get_superadmin_name(): string
	{
		return $this->get_property(self::SUPERADMIN_NAME);
	}

	public function set_superadmin_name(string $superadmin_name): void
	{
		$this->set_property(self::SUPERADMIN_NAME, $superadmin_name);
	}

	public function get_menu_opening_type(): string
	{
		return $this->get_property(self::MENU_OPENING_TYPE);
	}

	public function set_menu_opening_type(string $menu_opening_type): void
	{
		$this->set_property(self::MENU_OPENING_TYPE, $menu_opening_type);
	}

	public function get_expansion_type(): string
	{
		return $this->get_property(self::EXPANSION_TYPE);
	}

	public function set_expansion_type(string $expansion_type): void
	{
		$this->set_property(self::EXPANSION_TYPE, $expansion_type);
	}

	public function get_disabled_body(): bool
	{
		return $this->get_property(self::DISABLED_BODY);
	}

	public function set_disabled_body(bool $disabled_body): void
	{
		$this->set_property(self::DISABLED_BODY, $disabled_body);
	}

	public function get_pushed_content(): bool
	{
		return $this->get_property(self::PUSHED_CONTENT);
	}

	public function set_pushed_content(bool $pushed_content): void
	{
		$this->set_property(self::PUSHED_CONTENT, $pushed_content);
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
			self::SUPERADMIN_ENABLED => false,
			self::SUPERADMIN_NAME    => '',
			self::MENU_OPENING_TYPE  => self::LEFT_MENU,
			self::EXPANSION_TYPE     => self::OVERLAP,
			self::DISABLED_BODY      => true,
			self::PUSHED_CONTENT     => true,
			self::AUTHORIZATIONS     => ['r-1' => 1, 'r0' => 1, 'r1' => 1]
        ];
	}

	/**
	 * Returns the configuration.
	 * @return SandboxConfig
	 */
	public static function load(): self
	{
		return ConfigManager::load(self::class, 'sandbox', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('sandbox', self::load(), 'config');
	}
}
?>
