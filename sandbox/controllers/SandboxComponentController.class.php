<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 3.0 - 2012 05 05
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SandboxComponentController extends DefaultModuleController
{
	private FormButtonDefaultSubmit $floating_messages_button;
	private HTMLForm $floating_messages;

	protected function get_template_to_use(): FileTemplate
	{
		return new FileTemplate('sandbox/SandboxComponentController.tpl');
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
			'TYPOGRAPHY'      => self::build_markup('sandbox/pagecontent/components/typography.tpl'),
			'COLOR'           => self::build_markup('sandbox/pagecontent/components/color.tpl'),
			'MEDIA'           => self::build_markup('sandbox/pagecontent/components/media.tpl'),
			'PROGRESSBAR'     => self::build_markup('sandbox/pagecontent/components/progressbar.tpl'),
			'LIST'            => self::build_markup('sandbox/pagecontent/components/list.tpl'),
			'EXPLORER'        => self::build_markup('sandbox/pagecontent/components/explorer.tpl'),
			'NOTATION'        => self::build_markup('sandbox/pagecontent/components/notation.tpl'),
			'TOOLTIP'         => self::build_markup('sandbox/pagecontent/components/tooltip.tpl'),
			'PAGINATION'      => self::build_markup('sandbox/pagecontent/components/pagination.tpl'),
			'TABLE'           => self::build_markup('sandbox/pagecontent/components/table.tpl'),
			'MESSAGE_HELPER'  => self::build_alert_markup(),
			'SANDBOX_SUBMENU' => SandboxSubMenu::get_submenu()
		]);
	}

	private function build_floating_messages(): void
	{
		$floating_messages = new HTMLForm('floating_messages', '', false);
		$this->floating_messages_button = new FormButtonDefaultSubmit($this->lang['sandbox.component.message.float.display'], 'floating_messages');
		$floating_messages->add_button($this->floating_messages_button);
		$this->floating_messages = $floating_messages;
	}

	private function build_markup(string $tpl): FileTemplate
	{
		$view = new FileTemplate($tpl);
		$view->add_lang($this->lang);

		$pagination_full = new ModulePagination(2, 15, 5);
		$pagination_full->set_url(new Url('#%d'));
		$pagination_light = new ModulePagination(2, 15, 5, Pagination::LIGHT_PAGINATION);
		$pagination_light->set_url(new Url('#%d'));
		$pagination = new ModulePagination(2, 15, 5);
		$pagination->set_url(new Url('#%d'));

		$view->put_all([
			'PAGINATION_FULL'  => $pagination_full->display(),
			'PAGINATION_LIGHT' => $pagination_light->display(),
			'PAGINATION_TABLE' => $pagination->display()
		]);
		return $view;
	}

	private function build_alert_markup(): FileTemplate
	{
		$view = new FileTemplate('sandbox/pagecontent/components/alert.tpl');
		$view->add_lang(array_merge($this->lang, $this->lang));

		$messages = [
			MessageHelper::display($this->lang['sandbox.component.message.notice'], MessageHelper::NOTICE),
			MessageHelper::display($this->lang['sandbox.component.message.question'], MessageHelper::QUESTION),
			MessageHelper::display($this->lang['sandbox.component.message.success'], MessageHelper::SUCCESS),
			MessageHelper::display($this->lang['sandbox.component.message.warning'], MessageHelper::WARNING),
			MessageHelper::display($this->lang['sandbox.component.message.error'], MessageHelper::ERROR),
			MessageHelper::display($this->lang['sandbox.component.message.member'], MessageHelper::MEMBER_ONLY),
			MessageHelper::display($this->lang['sandbox.component.message.modo'], MessageHelper::MODERATOR_ONLY),
			MessageHelper::display($this->lang['sandbox.component.message.admin'], MessageHelper::ADMIN_ONLY)
		];

		foreach ($messages as $message)
		{
			$view->assign_block_vars('messages', ['VIEW' => $message]);
		}

		$this->build_floating_messages();
		if ($this->floating_messages_button->has_been_submited() && $this->floating_messages->validate()) {
			$view->put_all([
				'FLOATING_SUCCESS'  => MessageHelper::display($this->lang['sandbox.component.message.float.unlimited'], MessageHelper::SUCCESS, -1),
				'FLOATING_NOTICE'   => MessageHelper::display($this->lang['sandbox.component.message.float.limited'], MessageHelper::NOTICE, 3),
				'FLOATING_WARNING'  => MessageHelper::display($this->lang['sandbox.component.message.float.unlimited'], MessageHelper::WARNING, -1),
				'FLOATING_ERROR'    => MessageHelper::display($this->lang['sandbox.component.message.float.limited'], MessageHelper::ERROR, 6)
			]);
		}
		$view->put('FLOATING_MESSAGES', $this->floating_messages->display());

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
		$graphical_environment->set_page_title($this->lang['sandbox.components'],$this->lang['sandbox.components']);

		$breadcrumb = $graphical_environment->get_breadcrumb();
		$breadcrumb->add($this->lang['sandbox.module.title'], SandboxUrlBuilder::home()->rel());
		$breadcrumb->add($this->lang['sandbox.components']);

		return $response;
	}
}
?>
