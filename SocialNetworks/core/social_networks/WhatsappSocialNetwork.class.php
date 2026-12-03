<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 5.1 - 2018 09 19
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class WhatsappSocialNetwork extends AbstractSocialNetwork
{
	const SOCIAL_NETWORK_ID = 'whatsapp';

	public function get_name(): string
	{
		return 'WhatsApp';
	}

	public function get_mobile_content_sharing_url(): string
	{
		return 'whatsapp://send?text=' . (rawurlencode((defined('TITLE') ? TITLE . ' ' : '') . HOST . REWRITED_SCRIPT));
	}

	public function is_mobile_only(): bool
	{
		return true;
	}
}
?>
