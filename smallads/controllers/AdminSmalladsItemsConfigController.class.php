<?php
/**
 * @copyright    &copy; 2005-2025 PHPBoost
 * @license      https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author       Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version      PHPBoost 6.0 - last update: 2026 12 03
 * @since        PHPBoost 5.1 - 2019 11 04
 * @author       Julien BRISWALTER <j1.seth@phpboost.com>
 * @author       Mipel <mipel@phpboost.com>
*/

class AdminSmalladsItemsConfigController extends DefaultAdminModuleController
{
	private CommentsConfig $comments_config;

	public function execute(HTTPRequestCustom $request): AdminSmalladsDisplayResponse
	{
		$this->init();

		$this->build_form();

		if ($this->submit_button->has_been_submited() && $this->form->validate())
		{
			$this->save();
			$this->form->get_field_by_id('max_weeks_number')->set_hidden(!$this->config->is_max_weeks_number_displayed());
			$this->form->get_field_by_id('suggested_items_nb')->set_hidden(!$this->config->get_enabled_items_suggestions());
			$this->view->put('MESSAGE_HELPER', MessageHelper::display($this->lang['warning.success.config'], MessageHelper::SUCCESS, 4));
		}

		$this->view->put('CONTENT', $this->form->display());

		return new AdminSmalladsDisplayResponse($this->view, $this->lang['smallads.items.config']);
	}

	private function init(): void
	{
		$this->comments_config = CommentsConfig::load();
	}

	private function build_form(): void
	{
		$form = new HTMLForm(self::class);

		$fieldset = new FormFieldsetHTML('smallads_options_config', $this->lang['smallads.items.config']);
		$form->add_fieldset($fieldset);

		$fieldset->add_field(new FormFieldSelectCurrencies('currency', $this->lang['smallads.currency'], $this->config->get_currency()));

		$fieldset->add_field(new FormFieldNumberEditor('display_delay_before_delete', $this->lang['smallads.delay.before.archiving'], $this->config->get_display_delay_before_delete(),
			[
				'min' => 1, 'max' => 7, 'required' => true,
				'description' => $this->lang['smallads.delay.before.archiving.clue']
			],
			[new FormFieldConstraintIntegerRange(1, 7)]
		));

		$fieldset->add_field(new FormFieldCheckbox('max_weeks_number_displayed', $this->lang['smallads.limit.max.weeks'], $this->config->is_max_weeks_number_displayed(),
			[
				'class'=> 'custom-checkbox',
				'events' => ['click' => '
					if (HTMLForms.getField("max_weeks_number_displayed").getValue())
                    {
						HTMLForms.getField("max_weeks_number").enable();
					}
                    else
                    {
						HTMLForms.getField("max_weeks_number").disable();
					}'
				]
			]
		));

		$fieldset->add_field(new FormFieldNumberEditor('max_weeks_number', $this->lang['smallads.max.weeks'], $this->config->get_max_weeks_number(),
			[
				'min' => 1, 'max' => 52, 'required' => true,
				'hidden' => !$this->config->is_max_weeks_number_displayed()
			],
			[new FormFieldConstraintIntegerRange(1, 52)]
		));

		$fieldset->add_field(new FormFieldSpacer('1_separator', ''));

		$fieldset->add_field(new FormFieldCheckbox('contact_level', $this->lang['smallads.contact.to.visitors'], $this->config->is_user_allowed(),
			[
				'class'=> 'custom-checkbox',
				'description' => $this->lang['smallads.contact.to.visitors.clue']
			]
		));

		$fieldset->add_field(new FormFieldCheckbox('display_email_enabled', $this->lang['smallads.enable.email.contact'], $this->config->is_email_displayed(),
			['class'=> 'custom-checkbox']
		));

		$fieldset->add_field(new FormFieldCheckbox('display_pm_enabled', $this->lang['smallads.enable.pm.contact'], $this->config->is_pm_displayed(),
			['class'=> 'custom-checkbox']
		));

		$fieldset->add_field(new FormFieldCheckbox('display_phone_enabled', $this->lang['smallads.enable.phone.contact'], $this->config->is_phone_displayed(),
			['class'=> 'custom-checkbox']
		));

		$fieldset->add_field(new FormFieldCheckbox('enabled_navigation_links', $this->lang['smallads.enable.related.links'], $this->config->get_enabled_navigation_links(),
			[
				'class' => 'custom-checkbox',
				'description' => $this->lang['smallads.related.links.clue']
			]
		));

		$fieldset->add_field(new FormFieldCheckbox('display_location_enabled', $this->lang['smallads.enable.location'], $this->config->is_location_displayed(),
			['class'=> 'custom-checkbox']
		));

		$fieldset->add_field(new FormFieldCheckbox('enabled_items_suggestions', $this->lang['smallads.enable.suggestions'], $this->config->get_enabled_items_suggestions(),
			[
				'class' => 'custom-checkbox',
				'events' => ['click' => '
					if (HTMLForms.getField("enabled_items_suggestions").getValue())
                    {
						HTMLForms.getField("suggested_items_nb").enable();
					}
                    else
                    {
						HTMLForms.getField("suggested_items_nb").disable();
					}'
				]
			]
		));

		$fieldset->add_field(new FormFieldNumberEditor('suggested_items_nb', $this->lang['smallads.suggestions.number'], $this->config->get_suggested_items_nb(),
			[
				'min' => 1, 'max' => 10,
				'hidden' => !$this->config->get_enabled_items_suggestions()
			],
			[new FormFieldConstraintIntegerRange(1, 10)]
		));

		$fieldset->add_field(new FormFieldSpacer('2_separator', ''));

		$fieldset->add_field(new SmalladsFormFieldSmalladType('smallad_type', $this->lang['smallads.type.add'], $this->config->get_smallad_types(),
			['class' => ' full-field']
		));

		// $fieldset->add_field(new SmalladsFormFieldBrand('smallad_brand', $this->lang['smallads.brand.add'], $this->config->get_brands(),
		// 	['class' => ' full-field']
		// ));

        $fieldset->add_field(new FormFieldRichTextEditor('default_content', $this->lang['smallads.default.content'], $this->config->get_default_content(),
			['rows' => 8, 'cols' => 47]
		));

		$this->submit_button = new FormButtonDefaultSubmit();
		$form->add_button($this->submit_button);
		$form->add_button(new FormButtonReset());

		$this->form = $form;
	}

	private function save(): void
	{
		$this->config->set_currency($this->form->get_value('currency')->get_raw_value());

		$this->config->set_smallad_types($this->form->get_value('smallad_type'));
		// $this->config->set_brands($this->form->get_value('smallad_brand'));

		if ($this->form->get_value('max_weeks_number_displayed'))
		{
			$this->config->display_max_weeks_number();
			$this->config->set_max_weeks_number($this->form->get_value('max_weeks_number'));
		}
		else
        {
			$this->config->hide_max_weeks_number();
        }

		$this->config->set_display_delay_before_delete($this->form->get_value('display_delay_before_delete'));

		if ($this->form->get_value('contact_level'))
        {
			$this->config->visitor_allowed_to_contact();
        }
		else
        {
			$this->config->visitor_not_allowed_to_contact();
        }

		if ($this->form->get_value('display_email_enabled'))
        {
			$this->config->display_email();
        }
		else
        {
			$this->config->hide_email();
        }

		if ($this->form->get_value('display_pm_enabled'))
        {
			$this->config->display_pm();
        }
		else
        {
			$this->config->hide_pm();
        }

		if ($this->form->get_value('display_phone_enabled'))
        {
			$this->config->display_phone();
        }
		else
        {
			$this->config->hide_phone();
        }

		$this->config->set_enabled_items_suggestions($this->form->get_value('enabled_items_suggestions'));
		if($this->form->get_value('enabled_items_suggestions'))
        {
			$this->config->set_suggested_items_nb($this->form->get_value('suggested_items_nb'));
        }

		$this->config->set_enabled_navigation_links($this->form->get_value('enabled_navigation_links'));

		if ($this->form->get_value('display_location_enabled'))
        {
			$this->config->display_location();
        }
		else
        {
			$this->config->hide_location();
        }

		$this->config->set_default_content($this->form->get_value('default_content'));

		SmalladsConfig::save();
		CategoriesService::get_categories_manager()->regenerate_cache();
		HooksService::execute_hook_action('edit_config', self::$module_id, ['title' => StringVars::replace_vars($this->lang['form.module.title'], ['module_name' => self::get_module_configuration()->get_name()]) . ' - ' . $this->lang['smallads.items.config'], 'url' => ModulesUrlBuilder::configuration()->rel()]);
	}
}
?>
