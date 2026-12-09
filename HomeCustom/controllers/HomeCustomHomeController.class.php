<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 09
 * @since       PHPBoost 6.1 - 2026 12 09
*/

class HomeCustomHomeController extends DefaultModuleController
{

	protected function get_template_to_use(): FileTemplate
	{
		return new FileTemplate('HomeCustom/home.tpl');
	}

	public function execute(HTTPRequestCustom $request): SiteDisplayResponse
	{
		$this->build_view();

		return $this->generate_response($request);
	}

    public function build_view()
    {

    }

	private function generate_response(HTTPRequestCustom $request): SiteDisplayResponse
	{
		$response = new SiteDisplayResponse($this->view);

		$graphical_environment = $response->get_graphical_environment();
			$graphical_environment->set_page_title($this->lang['homecustom.module.title'], '');
		$graphical_environment->get_seo_meta_data()->set_canonical_url(HomeCustomUrlBuilder::home());

		$breadcrumb = $graphical_environment->get_breadcrumb();
		$breadcrumb->add($this->lang['homecustom.module.title'], HomeCustomUrlBuilder::home());

		return $response;
	}

	public static function get_view(): FileTemplate
	{
		$object = new self('HomeCustom');
		$object->build_view(AppContext::get_request());
		return $object->view;
	}
}
?>
