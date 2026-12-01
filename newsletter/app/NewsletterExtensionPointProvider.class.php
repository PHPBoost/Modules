<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 3.0 - 2011 03 11
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      xela <xela@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class NewsletterExtensionPointProvider extends ExtensionPointProvider
{
	function __construct()
	{
		parent::__construct('newsletter');
	}

	public function css_files(): ModuleCssFiles
	{
		$module_css_files = new ModuleCssFiles();
		$module_css_files->adding_always_displayed_file('newsletter_mini.css');
		return $module_css_files;
	}

	public function extended_field(): ExtendedFields
	{
		return new ExtendedFields([new RegisterNewsletterExtendedField()]);
	}

	public function home_page(): DefaultHomePageDisplay
	{
		return new DefaultHomePageDisplay($this->get_id(), NewsletterHomeController::get_view());
	}

	public function menus(): ModuleMenus
	{
		return new ModuleMenus([new NewsletterModuleMiniMenu()]);
	}

	public function sitemap(): NewsletterSitemapExtensionPoint
	{
		return new NewsletterSitemapExtensionPoint();
	}

	public function tree_links(): NewsletterTreeLinks
	{
		return new NewsletterTreeLinks();
	}

	public function url_mappings(): UrlMappings
	{
		return new UrlMappings([new DispatcherUrlMapping('/newsletter/index.php')]);
	}
}
?>
