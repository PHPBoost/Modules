<?php
/**
 * @package     Builder
 * @subpackage  Table\filter\sql
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      xela <xela@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 5.0 - 2021 06 23
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class HTMLTableapprovedSQLFilter extends HTMLTableCheckboxFilter implements SQLFragmentBuilder
{
	private static int $param_id_index = 0;
	private string $db_field;
	private string $parameter_value;

	public function __construct(string $db_field, string $name, string $label, bool $checked = FormFieldCheckbox::CHECKED)
	{
		$this->db_field = $db_field;
		$this->parameter_value = $parameter_value = 0;
		parent::__construct($name, $label, $checked);
	}

	public function get_sql(): SQLFragment
	{
		$parameter_name = $this->get_sql_value_parameter_prefix() . '_' . $this->db_field;
		$query = $this->db_field . ' = :' . $parameter_name;
		$parameters = [$parameter_name => $this->parameter_value];

		return new SQLFragment($query, $parameters);
	}

	public function is_value_allowed(mixed $value): bool
    {
        if (!is_numeric($value))
        {
            return false;
        }
        else
        {
			$this->parameter_value = empty($value) ? 1 : 0;
			$this->set_value($value);

			return true;
        }
    }

    protected function get_sql_value_parameter_prefix()
    {
        return self::class . '_' . self::$param_id_index++;
    }
}

?>
