<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 3.0 - 2012 05 05
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SearchSetup extends DefaultModuleSetup
{
	private static DBMSUtils $db_utils;
	public static string $search_index_table;
	public static string $search_results_table;

	public static function __static(): void
	{
		self::$db_utils = PersistenceContext::get_dbms_utils();

		self::$search_index_table = PREFIX . 'search_index';
		self::$search_results_table = PREFIX . 'search_results';
	}

	public function install(): void
	{
		$this->drop_tables();
		$this->create_tables();
	}

	public function uninstall(): void
	{
		$this->drop_tables();
		$this->delete_configuration();
	}

	private function drop_tables(): void
	{
		self::$db_utils->drop([self::$search_index_table, self::$search_results_table]);
	}

	private function create_tables(): void
	{
		$this->create_search_index_table();
		$this->create_search_results_table();
	}

	private function create_search_index_table(): void
	{
		$fields = [
			'id_search' => ['type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1],
			'id_user' => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'module' => ['type' => 'string', 'length' => 64, 'notnull' => 1, 'default' => 0],
			'search' => ['type' => 'string', 'length' => 50, 'notnull' => 1, 'default' => "''"],
			'options' => ['type' => 'string', 'length' => 50, 'notnull' => 1, 'default' => "''"],
			'last_search_use' => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'times_used' => ['type' => 'integer', 'length' => 3, 'notnull' => 1, 'default' => 0]
		];
		$options = [
			'primary' => ['id_search'],
			'indexes' => [
				'id_user' => ['type' => 'unique', 'fields' => ['id_user', 'module', 'search', 'options']],
				'last_search_use' => ['type' => 'key', 'fields' => 'last_search_use']
			]
		];
		self::$db_utils->create_table(self::$search_index_table, $fields, $options);
	}

	private function create_search_results_table(): void
	{
		$fields = [
			'id_search' => ['type' => 'integer', 'length' => 11, 'autoincrement' => true, 'notnull' => 1],
			'id_content' => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
			'title' => ['type' => 'string', 'length' => 255, 'notnull' => 1, 'default' => "''"],
			'relevance' => ['type' => 'decimal', 'scale' => 3, 'notnull' => 1, 'default' => 0.00],
			'link' => ['type' => 'string', 'length' => 255, 'notnull' => 1, 'default' => "''"]

		];

		$options = [
			'primary' => ['id_search', 'id_content'],
			'indexes' => [
				'relevance' => ['type' => 'key', 'fields' => 'relevance']
			]
		];
		self::$db_utils->create_table(self::$search_results_table, $fields, $options);
	}

	private function delete_configuration(): void
	{
		ConfigManager::delete('search', 'config');
	}
}
?>
