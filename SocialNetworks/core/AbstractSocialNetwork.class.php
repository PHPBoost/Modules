<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 5.1 - 2018 04 13
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

abstract class AbstractSocialNetwork implements SocialNetwork
{
	const SOCIAL_NETWORK_ID = '';

	public function get_name(): string
	{
		return '';
	}

	public function get_icon_name(): string
	{
		return static::SOCIAL_NETWORK_ID;
	}

	public function get_css_class(): string
	{
		return static::SOCIAL_NETWORK_ID;
	}

	public function has_content_sharing_url(): bool
	{
		return $this->get_content_sharing_url() != '';
	}

	public function get_content_sharing_url(): string
	{
		return '';
	}

	public function has_mobile_content_sharing_url(): bool
	{
		return $this->get_mobile_content_sharing_url() != '';
	}

	public function get_mobile_content_sharing_url(): string
	{
		return '';
	}

	public function is_mobile_only(): bool
	{
		return false;
	}

	public function is_desktop_only(): bool
	{
		return false;
	}

	public function get_share_image_renderer_html(): string
	{
		$tpl = new FileTemplate('SocialNetworks/share_image_render.tpl');
		$tpl->put_all([
			'NAME' => $this->get_name(),
			'ICON_NAME' => $this->get_icon_name(),
		]);
		return $tpl->render();
	}

	public function has_authentication(): bool
	{
		return $this->get_external_authentication() !== false && $this->get_external_authentication() instanceof ExternalAuthentication;
	}

	public function get_external_authentication(): mixed
	{
		return false;
	}

	public function authentication_identifiers_needed(): bool
	{
		return true;
	}

	public function authentication_client_secret_needed(): bool
	{
		return true;
	}

	public function get_identifiers_creation_url(): string
	{
		return '';
	}

	public function callback_url_needed(): bool
	{
		return true;
	}
}
?>
