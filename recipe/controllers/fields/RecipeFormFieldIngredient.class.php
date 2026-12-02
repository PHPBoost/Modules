<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 02
 * @since       PHPBoost 6.0 - 2022 08 26
 */

class RecipeFormFieldIngredient extends AbstractFormField
{
    private $max_input = 200;

    public function __construct(string $id, string $label, array $value = [], array $field_options = [], array $constraints = [])
    {
        parent::__construct($id, $label, $value, $field_options, $constraints);
    }

    function display(): FileTemplate
    {
        $template = $this->get_template_to_use();

        $view = new FileTemplate('recipe/fields/RecipeFormFieldIngredient.tpl');
        $view->add_lang(LangLoader::get_all_langs('recipe'));

        $view->put_all([
            'NAME'       => $this->get_html_id(),
            'ID'         => $this->get_html_id(),
            'C_DISABLED' => $this->is_disabled()
        ]);

        $this->assign_common_template_variables($template);

        $i = 0;
        foreach ($this->get_value() as $id => $options)
        {
            $view->assign_block_vars('fieldelements', [
                'ID'          => $i,
                'INGREDIENT' => $options['ingredient'],
                'AMOUNT' => $options['amount']
            ]);
            $i++;
        }

        if ($i == 0)
        {
            $view->assign_block_vars('fieldelements', [
                'ID'          => $i,
                'INGREDIENT' => '',
                'AMOUNT' => ''
            ]);
        }

        $view->put_all([
            'MAX_INPUT'     => $this->max_input,
            'FIELDS_NUMBER' => $i == 0 ? 1 : $i
        ]);

        $template->assign_block_vars('fieldelements', [
            'ELEMENT' => $view->render()
        ]);

        return $template;
    }

    public function retrieve_value(): void
    {
        $request = AppContext::get_request();
        $values = [];
        for ($i = 0; $i < $this->max_input; $i++)
        {
            $field_ingredient_id = 'field_ingredient_' . $this->get_html_id() . '_' . $i;
            if ($request->has_postparameter($field_ingredient_id))
            {
                $field_ingredient = $request->get_poststring($field_ingredient_id);
                $field_amount_id = 'field_amount_' . $this->get_html_id() . '_' . $i;
                $field_amount = $request->get_poststring($field_amount_id);

                if (!empty($field_ingredient))
                {
                    $values[] = ['amount' => $field_amount, 'ingredient' => $field_ingredient];
                }
            }
        }
        $this->set_value($values);
    }

    protected function compute_options(array &$field_options): void
    {
        foreach ($field_options as $attribute => $value)
        {
            $attribute = TextHelper::strtolower($attribute);
            switch ($attribute)
            {
            case 'max_input':
                $this->max_input = $value;
                unset($field_options['max_input']);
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
