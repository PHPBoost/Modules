<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 02
 * @since       PHPBoost 3.0 - 2012 04 27
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class BugtrackerCommentsTopic extends CommentsTopic
{
	public function __construct()
	{
		parent::__construct('bugtracker');
	}

	public function get_authorizations(): CommentsAuthorizations
	{
		$authorizations = new CommentsAuthorizations();
		$authorizations->set_authorized_access_module(BugtrackerAuthorizationsService::check_authorizations()->read());
		return $authorizations;
	}

	public function get_events(): BugtrackerCommentsTopicEvents
	{
		return new BugtrackerCommentsTopicEvents($this);
	}

	public function is_displayed(): bool
	{
		return true;
	}
}
?>
