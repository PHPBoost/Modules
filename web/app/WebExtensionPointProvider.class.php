<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 05
 * @since       PHPBoost 4.1 - 2014 08 21
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @author      xela <xela@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class WebExtensionPointProvider extends ItemsModuleExtensionPointProvider
{
    public function comments(): CommentsTopics
    {
        return new CommentsTopics([new WebCommentsTopic()]);
    }

    public function home_page(): DefaultHomePageDisplay
    {
        return new DefaultHomePageDisplay($this->get_id(), WebCategoryController::get_view());
    }

    public function lobby(): array
    {
        return [
            new WebLobbyItemsProvider('web'),
            new WebLobbyCategoryProvider('web'),
        ];
    }
}
?>
