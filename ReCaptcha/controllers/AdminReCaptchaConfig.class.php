<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 02
 * @since       PHPBoost 4.1 - 2015 09 18
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class AdminReCaptchaConfig extends DefaultAdminModuleController
{
	public static function __static(): void
	{
		self::$module_id = 'ReCaptcha';
	}

	public function __construct(string $locale = '')
	{
		self::$module_id = 'ReCaptcha';

		$this->init_parameters($locale);
		$this->init_view();
	}

	protected function init_parameters(string $locale = ''): void
	{
		$this->request = AppContext::get_request();
		$this->config = ReCaptchaConfig::load();
		$this->lang = LangLoader::get_all_langs(self::$module_id, $locale);
	}

	protected function init_view(): void
	{
		$this->view = $this->get_template_to_use();

		$this->view->add_lang($this->lang);
	}

	public function execute(HTTPRequestCustom $request): AdminMenuDisplayResponse
	{
		$this->build_form();

		if ($this->submit_button->has_been_submited() && $this->form->validate())
		{
			$this->save();
			$this->execute_edit_config_hook();
			$this->view->put('MESSAGE_HELPER', MessageHelper::display($this->lang['warning.success.config'], MessageHelper::SUCCESS, 5));
		}

		$this->view->put('CONTENT', $this->form->display());

		return $this->build_response($this->view);
	}

	private function build_form(): void
	{
		$form = new HTMLForm(self::class);

		$fieldset = new FormFieldsetHTML('config', $this->lang['config.title']);
		$form->add_fieldset($fieldset);

		$this->display_fields($fieldset);

		$this->submit_button = new FormButtonDefaultSubmit();
		$form->add_button($this->submit_button);
		$form->add_button(new FormButtonReset());

		$this->form = $form;
	}

	private function display_fields(FormFieldset $fieldset): mixed
	{
		$fieldset->add_field(new FormFieldFree('explain', '', $this->lang['config.recaptcha-explain']));

		$fieldset->add_field(new FormFieldTextEditor('site_key', $this->lang['config.site_key'], $this->config->get_site_key(),
			['required' => true],
			[new FormFieldConstraintLengthMin(30)]
		));

		$fieldset->add_field(new FormFieldPasswordEditor('secret_key', $this->lang['config.secret_key'], $this->config->get_secret_key(),
			['required' => true],
			[new FormFieldConstraintLengthMin(30)]
		));

		$fieldset->add_field(new FormFieldCheckbox('invisible_mode_enabled', $this->lang['config.invisible_mode_enabled'], $this->config->is_invisible_mode_enabled(),
			[
				'class' => 'custom-checkbox',
				'description' => $this->lang['config.invisible_mode_enabled.explain']
			]
		));
        return null;
	}

	private function save(): void
	{
		$this->config->set_site_key($this->form->get_value('site_key'));
		$this->config->set_secret_key($this->form->get_value('secret_key'));
		if ($this->form->get_value('invisible_mode_enabled'))
        {
			$this->config->enable_invisible_mode();
        }
		else
        {
			$this->config->disable_invisible_mode();
        }

		ReCaptchaConfig::save();
	}

	protected function execute_edit_config_hook(): void
	{
		HooksService::execute_hook_action('edit_config', self::$module_id, ['title' => StringVars::replace_vars($this->lang['form.module.title'], ['module_name' => self::get_module_configuration()->get_name()]), 'url' => ModulesUrlBuilder::configuration()->rel()]);
	}

	private function build_response(View $view): AdminMenuDisplayResponse
	{
		$title = $this->lang['form.configuration'];

		$response = new AdminMenuDisplayResponse($view);
		$response->set_title($title);
		$response->add_link($this->lang['config.title'], DispatchManager::get_url('/ReCaptcha', '/admin/config/'));
		$env = $response->get_graphical_environment();
		$env->set_page_title($title);

		return $response;
	}

	public static function get_form_fields(FormFieldset $fieldset, string $locale = ''): mixed
	{
		$object = new self($locale);
		return $object->display_fields($fieldset);
	}

	public static function save_config(HTMLForm $form): void
	{
		$object = new self();
		$object->form = $form;
		$object->save();
	}

	public static function get_module(): Module
	{
		self::$module = ModulesManager::get_module('ReCaptcha');

		return self::$module;
	}
}
?>
