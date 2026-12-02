<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 02
 * @since       PHPBoost 3.0 - 2012 04 16
 * @author      xela <xela@phpboost.com>
 * @author      Maxence CAUDERLIER <mxkoder@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class BugtrackerExtensionPointProvider extends ExtensionPointProvider
{
	public function __construct()
	{
		parent::__construct('bugtracker');
	}

	public function comments(): CommentsTopics
	{
		return new CommentsTopics([new BugtrackerCommentsTopic()]);
	}

	public function css_files(): ModuleCssFiles
	{
		$module_css_files = new ModuleCssFiles();
		$module_css_files->adding_running_module_displayed_file('bugtracker.css');
		return $module_css_files;
	}

	public function js_files(): ModuleJsFiles
	{
		$js_file = new ModuleJsFiles();
		$js_file->adding_running_module_displayed_file('chart.min.js');
		return $js_file;
	}

	public function feeds(): BugtrackerFeedProvider
	{
		return new BugtrackerFeedProvider();
	}

	public function home_page(): DefaultHomePageDisplay
	{
		return new DefaultHomePageDisplay($this->get_id(), BugtrackerUnsolvedListController::get_view());
	}

	public function search(): BugtrackerSearchable
	{
		return new BugtrackerSearchable();
	}

	public function sitemap(): BugtrackerSitemapExtensionPoint
	{
		return new BugtrackerSitemapExtensionPoint();
	}

	public function tree_links(): BugtrackerTreeLinks
	{
		return new BugtrackerTreeLinks();
	}

	public function url_mappings(): UrlMappings
	{
		return new UrlMappings([new DispatcherUrlMapping('/bugtracker/index.php')]);
	}
}
?>
