<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 10 31
 * @since       PHPBoost 5.0 - 2017 04 03
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class GoogleMapsFormFieldMultipleMarkers extends AbstractFormField
{
	private int $max_input = 50;
    private bool $include_api = true;

	/**
	 * Constructs a GoogleMapsFormFieldSimpleAddress.
	 * @param string $id Field identifier
	 * @param string $label Field label
	 * @param mixed $value Default value
	 * @param array $field_options Map containing the options
	 * @param FormFieldConstraint[] $constraints The constraints checked during the validation
	 */
	public function __construct(string $id, string $label, mixed $value, array $field_options = [], array $constraints = [])
	{
		parent::__construct($id, $label, $value, $field_options, $constraints);
		$this->set_css_form_field_class('form-field-map multiple-markers');
	}

	public function display(): Template
	{
		$template = $this->get_template_to_use();
		$config   = GoogleMapsConfig::load();

		$field_tpl = new FileTemplate('GoogleMaps/fields/GoogleMapsFormFieldMultipleMarkers.tpl');
		$field_tpl->add_lang(LangLoader::get_all_langs('GoogleMaps'));

		$this->assign_common_template_variables($template);

		$markers = TextHelper::deserialize($this->get_value());

		$i = 0;
		if (is_array($markers))
		{
			if (array_key_exists(0, $markers))
			{
				foreach ($markers as $m)
				{
					if (!($m instanceof GoogleMapsMarker))
					{
						$marker = new GoogleMapsMarker();

						$marker->set_properties([
							'name' => isset($m['name']) ? $m['name'] : '',
							'address' => isset($m['address']) ? $m['address'] : '',
							'latitude' => isset($m['latitude']) ? $m['latitude'] : '',
							'longitude' => isset($m['longitude']) ? $m['longitude'] : '',
							'zoom' => isset($m['zoom']) ? $m['zoom'] : 0,
							'address_displayed_on_label' => isset($m['address_displayed_on_label']) ? $m['address_displayed_on_label'] : ''
						]);
					}
					else
                    {
						$marker = $m;
                    }

					$field_tpl->assign_block_vars('fieldelements', array_merge($marker->get_array_tpl_vars(), [
						'ID' => $i
					]));

					$i++;
				}
			}
			else
			{
				if (!($markers instanceof GoogleMapsMarker))
				{
					$marker = new GoogleMapsMarker();

					$marker->set_properties([
						'name' => isset($markers['name']) ? $markers['name'] : '',
						'address' => isset($markers['address']) ? $markers['address'] : '',
						'latitude' => isset($markers['latitude']) ? $markers['latitude'] : '',
						'longitude' => isset($markers['longitude']) ? $markers['longitude'] : '',
						'zoom' => isset($markers['zoom']) ? $markers['zoom'] : '',
						'address_displayed_on_label' => isset($markers['address_displayed_on_label']) ? $markers['address_displayed_on_label'] : ''
					]);
				}
				else
                {
					$marker = $markers;
                }

				$field_tpl->assign_block_vars('fieldelements', array_merge($marker->get_array_tpl_vars(), [
					'ID' => $i
				]));

				$i++;
			}
		}
		else
		{
			if (!($markers instanceof GoogleMapsMarker))
			{
				$marker = new GoogleMapsMarker();
				$marker->set_address($markers);
			}
			else
            {
				$marker = $markers;
            }

			$field_tpl->assign_block_vars('fieldelements', array_merge($marker->get_array_tpl_vars(), [
				'ID' => $i
			]));

			$i++;
		}

		$field_tpl->put_all([
			'C_INCLUDE_API' => $this->include_api,
			'C_CLASS' => !empty($this->get_css_class()),
			'API_KEY' => $config->get_api_key(),
			'DEFAULT_LATITUDE' => $config->get_default_marker_latitude(),
			'DEFAULT_LONGITUDE' => $config->get_default_marker_longitude(),
			'NAME' => $this->get_html_id(),
			'HTML_ID' => $this->get_html_id(),
			'CLASS' => $this->get_css_class(),
			'C_READONLY' => $this->is_readonly(),
			'C_DISABLED' => $this->is_disabled(),
			'MAX_INPUT' => $this->max_input,
			'NBR_FIELDS' => $i
		]);

		$template->assign_block_vars('fieldelements', [
			'ELEMENT' => $field_tpl->render()
		]);

		return $template;
	}

	public function retrieve_value(): void
	{
		$request = AppContext::get_request();
		$values = [];
		for ($i = 0; $i <= $this->max_input; $i++)
		{
			$field_address_id = $this->get_html_id() . '-' . $i;
			if ($request->has_postparameter($field_address_id))
			{
				$field_name_id = 'name-' . $this->get_html_id() . '-' . $i;
				$field_latitude_id = 'latitude-' . $this->get_html_id() . '-' . $i;
				$field_longitude_id = 'longitude-' . $this->get_html_id() . '-' . $i;
				$field_zoom_id = 'zoom-' . $this->get_html_id() . '-' . $i;

				$marker = new GoogleMapsMarker($request->get_poststring($field_address_id), $request->get_poststring($field_latitude_id), $request->get_poststring($field_longitude_id), $request->get_poststring($field_name_id), $request->get_poststring($field_zoom_id));

				$values[] = $marker->get_properties();
			}
		}

		$this->set_value(TextHelper::serialize($values));
	}

	protected function compute_options(array &$field_options): void
	{
		foreach($field_options as $attribute => $value)
		{
			$attribute = TextHelper::strtolower($attribute);
			switch ($attribute)
			{
				case 'max_input':
					$this->max_input = $value;
					unset($field_options['max_input']);
					break;
				case 'include_api':
					$this->include_api = (bool)$value;
					unset($field_options['include_api']);
					break;
			}
		}
		parent::compute_options($field_options);
	}

	protected function get_default_template(): FileTemplate
	{
		return new FileTemplate('framework/builder/form/FormField.tpl');
	}
}
?>
