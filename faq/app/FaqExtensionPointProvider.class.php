<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 29
 * @since       PHPBoost 4.0 - 2014 09 02
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      xela <xela@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class FaqExtensionPointProvider extends ExtensionPointProvider
{
	public function __construct()
	{
		parent::__construct('faq');
	}

	public function css_files(): mixed
	{
		$module_css_files = new ModuleCssFiles();
		$module_css_files->adding_always_displayed_file('faq_mini.css');
		$module_css_files->adding_running_module_displayed_file('faq.css');
		return $module_css_files;
	}

	public function feeds(): mixed
	{
		return new FaqFeedProvider();
	}

	public function home_page(): mixed
	{
		return new DefaultHomePageDisplay($this->get_id(), FaqCategoryController::get_view());
	}

	public function menus(): mixed
	{
		return new ModuleMenus([new FaqModuleMiniMenu()]);
	}

	public function search(): mixed
	{
		return new FaqSearchable();
	}

	public function sitemap(): mixed
	{
		return new DefaultSitemapCategoriesModule('faq');
	}

	public function tree_links(): mixed
	{
		return new FaqTreeLinks();
	}

	public function url_mappings(): mixed
	{
		return new UrlMappings([new DispatcherUrlMapping('/faq/index.php')]);
	}
}
?>
