<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Geoffrey ROGUELON <liaght@gmail.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 3.0 - 2009 07 26
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class LastcomsAuthorizationsService
{
	const READ_AUTHORIZATIONS = 1;

	public static function check_authorizations(): mixed
	{
		$instance = new self();
		return $instance;
	}

	public function read(): int
	{
		return $this->get_authorizations(self::READ_AUTHORIZATIONS);
	}

	private function get_authorizations(int $bit): int
	{
		return AppContext::get_current_user()->check_auth(LastcomsConfig::load()->get_authorizations(), $bit);
	}
}
?>
