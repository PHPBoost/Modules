<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 5.1 - 2018 04 10
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class FacebookSocialNetwork extends AbstractSocialNetwork
{
	const SOCIAL_NETWORK_ID = 'facebook';

	public function get_name(): string
	{
		return 'Facebook';
	}

	public function get_icon_name(): string
	{
		return self::SOCIAL_NETWORK_ID . '-f';
	}

	public function get_content_sharing_url(): string
	{
		return 'https://www.facebook.com/share.php?u=' . (rawurlencode(HOST . REWRITED_SCRIPT));
	}

	public function get_external_authentication(): FacebookExternalAuthentication
	{
		return new FacebookExternalAuthentication();
	}

	public function get_identifiers_creation_url(): string
	{
		return 'https://developers.facebook.com';
	}
}
?>
