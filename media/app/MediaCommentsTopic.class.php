<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 3.0 - 2011 09 23
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class MediaCommentsTopic extends CommentsTopic
{
	public function __construct()
	{
		parent::__construct('media');
	}

	public function get_authorizations(): CommentsAuthorizations
	{
		$authorizations = new CommentsAuthorizations();
		$authorizations->set_authorized_access_module(CategoriesAuthorizationsService::check_authorizations($this->get_id_category(), 'media')->read());
		return $authorizations;
	}

	public function is_displayed(): bool
	{
		return true;
	}

	private function get_id_category(): int
	{
		return PersistenceContext::get_querier()->get_column_value(MediaSetup::$media_table, 'id_category', 'WHERE id = :id', ['id' => $this->get_id_in_module()]);
	}
}
?>
