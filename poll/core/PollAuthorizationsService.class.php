<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      xela <xela@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 6.0 - 2020 05 14
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class PollAuthorizationsService extends CategoriesAuthorizationsService
{
	public function vote(): bool
	{
		return $this->is_authorized(PollConfig::VOTE_AUTHORIZATIONS);
	}

	public function display_votes_result(): bool
	{
		return $this->is_authorized(PollConfig::DISPLAY_VOTES_RESULT_AUTHORIZATIONS);
	}
}
?>