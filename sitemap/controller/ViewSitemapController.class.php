<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Benoit SAUTEL <ben.popeye@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 3.0 - 2009 12 09
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class ViewSitemapController extends DefaultModuleController
{
	public function execute(HTTPRequestCustom $request): SiteDisplayResponse
	{
		$view = $this->build_view();

		$response = new SiteDisplayResponse($view);
		$graphical_environment = $response->get_graphical_environment();
		$graphical_environment->set_page_title($this->lang['sitemap.module.title']);
		$graphical_environment->get_seo_meta_data()->set_description(StringVars::replace_vars($this->lang['sitemap.seo.description'], ['site' => GeneralConfig::load()->get_site_name()]));
		$graphical_environment->get_seo_meta_data()->set_canonical_url(SitemapUrlBuilder::view_sitemap());
		return $response;
	}

	private function build_view(): FileTemplate
	{
		$config_html = new SitemapExportConfig(
			'sitemap/export/sitemap.html.tpl',
			'sitemap/export/module_map.html.tpl',
			'sitemap/export/sitemap_section.html.tpl',
			'sitemap/export/sitemap_link.html.tpl'
		);

		$sitemap = SitemapService::get_personal_sitemap();

		$view = new FileTemplate('sitemap/ViewSitemapController.tpl');
		$view->add_lang($this->lang);
		$view->put('SITEMAP', $sitemap->export($config_html));
		return $view;
	}

	public static function get_view(): FileTemplate
	{
		$object = new self('sitemap');
		return $object->build_view();
	}
}
?>
