<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 02
 * @since       PHPBoost 3.0 - 2012 05 05
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SandboxBbcodeController extends DefaultModuleController
{
	protected function get_template_to_use(): FileTemplate
	{
		return new FileTemplate('sandbox/SandboxBbcodeController.tpl');
	}

	public function execute(HTTPRequestCustom $request): SiteDisplayResponse
	{
		$this->check_authorizations();

		$this->build_view();

		return $this->generate_response();
	}

	private function build_view(): void
	{
		$this->view->put_all([
			'TYPOGRAPHY'      => self::build_markup('sandbox/pagecontent/bbcode/typography.tpl'),
			'BLOCKS'          => self::build_markup('sandbox/pagecontent/bbcode/blocks.tpl'),
			'CODE'            => self::build_markup('sandbox/pagecontent/bbcode/code.tpl'),
			'LIST'            => self::build_markup('sandbox/pagecontent/bbcode/list.tpl'),
			'TABLE'           => self::build_markup('sandbox/pagecontent/bbcode/table.tpl'),
			'SANDBOX_SUBMENU' => SandboxSubMenu::get_submenu()
		]);
	}

	private function build_markup(string $tpl): FileTemplate
	{
		$view = new FileTemplate($tpl);
		$view->add_lang($this->lang);
		return $view;
	}

	private function check_authorizations(): void
	{
		if (!SandboxAuthorizationsService::check_authorizations()->read())
		{
			$error_controller = PHPBoostErrors::user_not_authorized();
			DispatchManager::redirect($error_controller);
		}
	}

	private function generate_response(): SiteDisplayResponse
	{
		$response = new SiteDisplayResponse($this->view);
		$graphical_environment = $response->get_graphical_environment();
		$graphical_environment->set_page_title($this->lang['sandbox.bbcode'], $this->lang['sandbox.module.title']);

		$breadcrumb = $graphical_environment->get_breadcrumb();
		$breadcrumb->add($this->lang['sandbox.module.title'], SandboxUrlBuilder::home()->rel());
		$breadcrumb->add($this->lang['sandbox.bbcode']);

		return $response;
	}
}
?>
