<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Geoffrey ROGUELON <liaght@gmail.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 2.0 - 2008 10 20
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      xela <xela@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

define('MEDIA_MAX_SEARCH_RESULTS', 100);

class MediaExtensionPointProvider extends ExtensionPointProvider
{
	function __construct()
	{
		parent::__construct('media');
	}

	public function comments(): CommentsTopics
	{
		return new CommentsTopics([new MediaCommentsTopic()]);
	}

	public function css_files(): ModuleCssFiles
	{
		$module_css_files = new ModuleCssFiles();
		$module_css_files->adding_running_module_displayed_file('media.css');
		return $module_css_files;
	}

	public function feeds(): MediaFeedProvider
	{
		return new MediaFeedProvider();
	}

	public function home_page(): DefaultHomePageDisplay
	{
		return new DefaultHomePageDisplay($this->get_id(), MediaDisplayCategoryController::get_view());
	}

	public function lobby(): array
	{
		return [
            new MediaLobbyProvider()
        ];
	}

	public function search(): MediaSearchable
	{
		return new MediaSearchable();
	}

	public function sitemap(): DefaultSitemapCategoriesModule
	{
		return new DefaultSitemapCategoriesModule('media');
	}

	public function tree_links(): MediaTreeLinks
	{
		return new MediaTreeLinks();
	}

	public function url_mappings(): UrlMappings
	{
		return new UrlMappings([new DispatcherUrlMapping('/media/index.php')]);
	}
}
?>
