<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 5.1 - 2018 09 19
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class TeamsSocialNetwork extends AbstractSocialNetwork
{
	const SOCIAL_NETWORK_ID = 'teams';

	public function get_name(): string
	{
		return 'Teams';
	}

	public function get_icon_name(): string
	{
		return 'microsoft';
	}

	public function get_content_sharing_url(): string
	{
		return 'https://teams.microsoft.com/share?href=' . (rawurlencode(HOST . REWRITED_SCRIPT)) . (defined('TITLE') ? '&text=' . rawurlencode(TITLE) : '');
	}

	public function is_desktop_only(): bool
	{
		return true;
	}
}
?>
