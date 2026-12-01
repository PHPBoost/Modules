<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 3.0 - 2012 02 01
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class OnlineUser extends User
{
	protected string $location_script;
	protected string $location_title;
	protected Date $last_update;
	protected URl|string|null $avatar;

	public function set_location_script(string $location_script): void
	{
		$this->location_script = $location_script;
	}

	public function get_location_script(): string
	{
		return $this->location_script;
	}

	public function set_location_title(string $location_title): void
	{
		$this->location_title = $location_title;
	}

	public function get_location_title(): string
	{
		return $this->location_title;
	}

	public function set_last_update(Date $last_update): void
	{
		$this->last_update = $last_update;
	}

	public function get_last_update(): Date
	{
		return $this->last_update;
	}

	public function set_avatar(Url|string|null $avatar): void
	{
		$this->avatar = !empty($avatar) ? Url::to_rel($avatar) : UserAccountsConfig::load()->get_default_avatar();
	}

	public function get_avatar(): Url|string
	{
		return $this->avatar;
	}

	public function has_avatar(): bool
	{
		return !empty($this->avatar);
	}
}
?>
