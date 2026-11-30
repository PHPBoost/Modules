<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 11
 * @since       PHPBoost 4.1 - 2015 02 25
 * @author      xela <xela@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class AdminForumDisplayResponse extends AdminMenuDisplayResponse
{
	public function __construct(Template $view, string $page_title)
	{
		parent::__construct($view);

		$lang = LangLoader::get_all_langs('forum');

		$this->add_link($lang['forum.ranks.management'], ForumUrlBuilder::manage_ranks());
		$this->add_link($lang['forum.rank.add'], ForumUrlBuilder::add_rank());
		$this->add_link($lang['form.configuration'], $this->module->get_configuration()->get_admin_main_page());
		$this->add_link($lang['form.documentation'], $this->module->get_configuration()->get_documentation());

		$this->get_graphical_environment()->set_page_title($page_title);
	}
}
?>
