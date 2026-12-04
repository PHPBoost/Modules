<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 5.1 - 2018 04 22
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SteamSocialNetwork extends AbstractSocialNetwork
{
	const SOCIAL_NETWORK_ID = 'steam';

	public function get_name(): string
	{
		return 'Steam';
	}

	public function get_icon_name(): string
	{
		return self::SOCIAL_NETWORK_ID . '-symbol';
	}

	public function get_external_authentication(): SteamExternalAuthentication
	{
		return new SteamExternalAuthentication();
	}

	public function authentication_client_secret_needed(): bool
	{
		return false;
	}

	public function get_identifiers_creation_url(): string
	{
		return 'http://steamcommunity.com/dev/apikey';
	}

	public function callback_url_needed(): bool
	{
		return false;
	}
}
?>
