<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 5.1 - 2018 03 15
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
*/

class SmalladsUsageTermsController extends DefaultModuleController
{
	protected function get_template_to_use(): FileTemplate
	{
		return new FileTemplate('smallads/SmalladsUsageTermsController.tpl');
	}

	public function execute(HTTPRequestCustom $request): SiteDisplayResponse
	{
		return $this->build_response($this->view);
	}

	private function build_response(View $view): SiteDisplayResponse
	{
		$response = new SiteDisplayResponse($this->view);

		$graphical_environment = $response->get_graphical_environment();
		$graphical_environment->set_page_title($this->lang['smallads.module.title']);
		$graphical_environment->get_seo_meta_data()->set_description(StringVars::replace_vars($this->lang['smallads.seo.description.usage.terms'], ['site' => GeneralConfig::load()->get_site_name()]));
		$graphical_environment->get_seo_meta_data()->set_canonical_url(SmalladsUrlBuilder::usage_terms());

		$breadcrumb = $graphical_environment->get_breadcrumb();
		$breadcrumb->add($this->lang['smallads.module.title'], SmalladsUrlBuilder::home());
		$breadcrumb->add($this->lang['smallads.usage.terms'], SmalladsUrlBuilder::usage_terms());

		$this->view->put('USAGE_TERMS_CONTENT', FormatingHelper::second_parse($this->config->get_usage_terms()));

		return $response;
	}
}
?>
