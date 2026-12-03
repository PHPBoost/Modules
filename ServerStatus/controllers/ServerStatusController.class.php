<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 4.0 - 2013 08 12
 * @author      mipel <mipel@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class ServerStatusController extends DefaultModuleController
{
	protected function get_template_to_use(): FileTemplate
	{
		return new FileTemplate('ServerStatus/ServerStatusController.tpl');
	}

	public function execute(HTTPRequestCustom $request): SiteDisplayResponse
	{
		$this->build_view();

		return $this->generate_response();
	}

	public function build_view(): void
	{
		$servers_number = 0;

		ServerStatusService::check_servers_status();
		$servers_list = $this->config->get_servers_list();

		foreach ($servers_list as $id => $server)
		{
			if ($server->is_authorized() && $server->is_displayed())
			{
				$this->view->assign_block_vars('servers', [
					'VIEW' => $server->get_view()
				]);
				$servers_number++;
			}
		}

		$this->view->put('C_SERVERS', $servers_number);
	}

	private function generate_response(): SiteDisplayResponse
	{
		$response = new SiteDisplayResponse($this->view);
		$graphical_environment = $response->get_graphical_environment();
		$graphical_environment->set_page_title($this->lang['server.module.title']);

		$breadcrumb = $graphical_environment->get_breadcrumb();
		$breadcrumb->add($this->lang['server.module.title'], ServerStatusUrlBuilder::home());
		$graphical_environment->get_seo_meta_data()->set_canonical_url(ServerStatusUrlBuilder::home());

		return $response;
	}
}
?>
