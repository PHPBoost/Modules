<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 4.1 - 2014 08 27
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SocialNetworksConfig extends AbstractConfigData
{
	const AUTHENTICATIONS_ENABLED    = 'authentications_enabled';
	const CLIENT_IDS                 = 'client_ids';
	const CLIENT_SECRETS             = 'client_secrets';
	const CONTENT_SHARING_ENABLED    = 'content_sharing_enabled';
	const SOCIAL_NETWORKS_ORDER      = 'social_networks_order';
	const ADDITIONAL_SOCIAL_NETWORKS = 'additional_social_networks';

	public function get_enabled_authentications(): array
	{
		return $this->get_property(self::AUTHENTICATIONS_ENABLED);
	}

	public function set_enabled_authentications(array $array): void
	{
		$this->set_property(self::AUTHENTICATIONS_ENABLED, $array);
	}

	public function is_authentication_enabled(string $social_network_id): bool
	{
		return in_array($social_network_id, $this->get_enabled_authentications());
	}

	public function is_authentication_available(string $social_network_id): bool
	{
		$server_configuration = new ServerConfiguration();
		return in_array($social_network_id, $this->get_enabled_authentications()) && $server_configuration->has_curl_extension();
	}

	public function get_client_ids(): array
	{
		return $this->get_property(self::CLIENT_IDS);
	}

	public function set_client_ids(array $array)
	{
		$this->set_property(self::CLIENT_IDS, $array);
	}

	public function get_client_id(string $social_network_id): string
	{
		$client_ids = $this->get_property(self::CLIENT_IDS);
		return isset($client_ids[$social_network_id]) ? $client_ids[$social_network_id] : '';
	}

	public function get_client_secrets(): array
	{
		return $this->get_property(self::CLIENT_SECRETS);
	}

	public function set_client_secrets(array $array)
	{
		$this->set_property(self::CLIENT_SECRETS, $array);
	}

	public function get_client_secret(string $social_network_id): string
	{
		$client_secrets = $this->get_property(self::CLIENT_SECRETS);
		return isset($client_secrets[$social_network_id]) ? $client_secrets[$social_network_id] : '';
	}

	public function get_enabled_content_sharing(): array
	{
		return $this->get_property(self::CONTENT_SHARING_ENABLED);
	}

	public function set_enabled_content_sharing(Array $array)
	{
		$this->set_property(self::CONTENT_SHARING_ENABLED, $array);
	}

	public function is_content_sharing_enabled(string $social_network_id): bool
	{
		return in_array($social_network_id, $this->get_enabled_content_sharing());
	}

	public function get_social_networks_order(): array
	{
		return $this->get_property(self::SOCIAL_NETWORKS_ORDER);
	}

	public function set_social_networks_order(array $array)
	{
		$this->set_property(self::SOCIAL_NETWORKS_ORDER, $array);
	}

	public function get_additional_social_networks(): array
	{
		return $this->get_property(self::ADDITIONAL_SOCIAL_NETWORKS);
	}

	public function add_additional_social_networks(string $value): void
	{
		$additional_social_networks = $this->get_property(self::ADDITIONAL_SOCIAL_NETWORKS);
		$additional_social_networks[] = $value;
		$this->set_property(self::ADDITIONAL_SOCIAL_NETWORKS, $additional_social_networks);
	}

	public function remove_additional_social_networks(string $value): void
	{
		$additional_social_networks = $this->get_property(self::ADDITIONAL_SOCIAL_NETWORKS);
		$key = array_search($value, $additional_social_networks);
		if ($key !== false)
		{
			unset($additional_social_networks[$key]);
			$this->set_property(self::ADDITIONAL_SOCIAL_NETWORKS, $additional_social_networks);
		}
	}

	public function get_default_values(): array
	{
		return [
			self::AUTHENTICATIONS_ENABLED    => [],
			self::CLIENT_IDS                 => [],
			self::CLIENT_SECRETS             => [],
			self::CONTENT_SHARING_ENABLED    => [FacebookSocialNetwork::SOCIAL_NETWORK_ID, TwitterSocialNetwork::SOCIAL_NETWORK_ID],
			self::SOCIAL_NETWORKS_ORDER      => [],
			self::ADDITIONAL_SOCIAL_NETWORKS => []
		];
	}

	/**
	 * Returns the configuration.
	 * @return SocialNetworksConfig
	 */
	public static function load(): self
	{
		return ConfigManager::load(self::class, 'social-networks', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('social-networks', self::load(), 'config');
	}
}
?>
