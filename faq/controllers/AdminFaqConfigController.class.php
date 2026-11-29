<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 29
 * @since       PHPBoost 4.0 - 2014 09 02
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class AdminFaqConfigController extends DefaultAdminModuleController
{
	public function execute(HTTPRequestCustom $request): DefaultAdminDisplayResponse
	{
		$this->build_form();

		if ($this->submit_button->has_been_submited() && $this->form->validate())
		{
			$this->save();
			$this->view->put('MESSAGE_HELPER', MessageHelper::display($this->lang['warning.success.config'], MessageHelper::SUCCESS, 5));
		}

		$this->view->put('CONTENT', $this->form->display());

		return new DefaultAdminDisplayResponse($this->view);
	}

	private function build_form(): void
	{
		$form = new HTMLForm(self::class);

		$fieldset = new FormFieldsetHTML('configuration', StringVars::replace_vars( $this->lang['form.module.title'], ['module_name' => self::get_module()->get_configuration()->get_name()]));
		$form->add_fieldset($fieldset);

		$fieldset->add_field(new FormFieldNumberEditor('categories_per_page', $this->lang['form.categories.per.page'], $this->config->get_categories_per_page(),
			['min' => 1, 'max' => 50, 'required' => true],
			[new FormFieldConstraintIntegerRange(1, 50)]
		));

		$fieldset->add_field(new FormFieldNumberEditor('categories_per_row', $this->lang['form.categories.per.row'], $this->config->get_categories_per_row(),
			['min' => 1, 'max' => 4, 'required' => true],
			[new FormFieldConstraintIntegerRange(1, 4)]
		));

		$fieldset->add_field(new FormFieldSimpleSelectChoice('display_type', $this->lang['faq.config.accordion'], $this->config->get_display_type(),
			[
				new FormFieldSelectChoiceOption($this->lang['faq.config.basic.view'], FaqConfig::BASIC_VIEW),
				new FormFieldSelectChoiceOption($this->lang['faq.config.siblings.view'], FaqConfig::SIBLINGS_VIEW)
			]
		));

		$fieldset->add_field(new FormFieldCheckbox('display_controls', $this->lang['faq.config.display.controls'], $this->config->are_control_buttons_displayed(),
			['class' => 'custom-checkbox', 'description' => $this->lang['faq.config.display.controls.clue'] ]
		));

		$fieldset->add_field(new FormFieldRichTextEditor('root_category_description', $this->lang['form.root.category.description'], $this->config->get_root_category_description(),
			['rows' => 8, 'cols' => 47]
		));

		$fieldset_authorizations = new FormFieldsetHTML('authorizations_fieldset', $this->lang['form.authorizations'],
			['description' => $this->lang['form.authorizations.clue']]
		);
		$form->add_fieldset($fieldset_authorizations);

		$auth_settings = new AuthorizationsSettings(RootCategory::get_authorizations_settings());
		$auth_settings->build_from_auth_array($this->config->get_authorizations());
		$fieldset_authorizations->add_field(new FormFieldAuthorizationsSetter('authorizations', $auth_settings));

		$this->submit_button = new FormButtonDefaultSubmit();
		$form->add_button($this->submit_button);
		$form->add_button(new FormButtonReset());

		$this->form = $form;
	}

	private function save(): void
	{
		$this->config->set_categories_per_page($this->form->get_value('categories_per_page'));
		$this->config->set_categories_per_row($this->form->get_value('categories_per_row'));
		$this->config->set_display_type($this->form->get_value('display_type')->get_raw_value());
		if($this->form->get_value('display_controls'))
        {
			$this->config->display_control_buttons();
        }
		else
        {
			$this->config->hide_control_buttons();
        }

		$this->config->set_root_category_description($this->form->get_value('root_category_description'));
		$this->config->set_authorizations($this->form->get_value('authorizations')->build_auth_array());

		FaqConfig::save();
		CategoriesService::get_categories_manager()->regenerate_cache();
		FaqCache::invalidate();

		HooksService::execute_hook_action('edit_config', self::$module_id, ['title' => StringVars::replace_vars($this->lang['form.module.title'], ['module_name' => self::get_module_configuration()->get_name()]), 'url' => ModulesUrlBuilder::configuration()->rel()]);
	}
}
?>
