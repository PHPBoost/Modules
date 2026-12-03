<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 5.1 - 2018 04 10
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class TumblrSocialNetwork extends AbstractSocialNetwork
{
	const SOCIAL_NETWORK_ID = 'tumblr';

	public function get_name(): string
	{
		return 'Tumblr';
	}

	public function get_content_sharing_url(): string
	{
		return 'https://www.tumblr.com/widgets/share/tool?canonicalUrl=' . (rawurlencode(HOST . REWRITED_SCRIPT)) . (defined('TITLE') ? '&title=' . rawurlencode(TITLE) : '');
	}
}
?>
