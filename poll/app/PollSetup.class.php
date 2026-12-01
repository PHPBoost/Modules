<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      xela <xela@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 6.0 - 2020 05 14
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class PollSetup extends DefaultModuleSetup
{
	protected function set_additional_tables(): void
	{
		$this->add_additional_table(PREFIX . 'poll_voters');
	}

	protected function create_additional_tables(): void
	{
		$fields = [
			'id' => ['type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1],
			'poll_id' => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'voter_user_id' => ['type' => 'integer', 'length' => 11, 'default' => 0],
			'voter_ip' => ['type' => 'string', 'length' => 50, 'notnull' => 1, 'default' => "''"],
			'vote_timestamp' => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0]
		];
		$options = [
			'primary' => ['id']
		];
		self::$dbms_utils->create_table(PREFIX . 'poll_voters', $fields, $options);
		self::$db_querier->insert(PREFIX . 'poll_voters', [
			'id' => 1,
			'poll_id' => 1,
			'voter_user_id' => -1,
			'voter_ip' => '0.0.0.0',
			'vote_timestamp' => time()
		]);
	}
}
?>
