<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 5.1 - 2018 09 20
 * @author      xela <xela@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class SmalladsModuleUpdateVersion extends ModuleUpdateVersion
{
	public function __construct()
	{
		parent::__construct('smallads');

		$this->content_tables = [PREFIX . 'smallads'];
		self::$delete_old_files_list = [
			'/controllers/AdminSmalladsConfigController.class.php',
			'/controllers/SmalladsHomeController.class.php',
			'/controllers/SmalladsDisplayCategoryController.class.php',
			'/controllers/SmalladsDisplayItemController.class.php',
			'/controllers/SmalladsDisplayMemberItemsController.class.php',
			'/controllers/SmalladsDisplayPendingItemsController.class.php',
			'/controllers/SmalladsDisplayTagController.class.php',
			'/controllers/SmalladsDisplayUsageTermsController.class.php',
			'/fields/SmalladsFormFieldSelectSources.class.php',
			'/lang/english/config.php',
			'/lang/english/currencies.php',
			'/lang/english/smallads_english.php',
			'/lang/french/config.php',
			'/lang/french/currencies.php',
			'/lang/french/smallads_french.php',
			'/phpboost/SmalladsComments.class.php',
			'/phpboost/SmalladsLastItemsMiniMenu.class.php',
			'/phpboost/SmalladsNewContent.class.php',
			'/phpboost/SmalladsSitemapExtensionPoint.class.php',
			'/phpboost/SmalladsHomePageExtensionPoint.class.php',
			'/services/Smallad.class.php',
			'/services/SmalladsAuthorizationsService.class.php',
			'/services/SmalladsKeywordsCache.class.php',
			'/templates/smallads.tpl',
			'/templates/SmalladsLastItemsMiniMenu.tpl',
			'/templates/fields/SmalladsFormFieldSelectSources.tpl',
			'/templates/images/button-next.png',
			'/templates/images/button-previous.png',
			'/templates/images/default.png',
			'/templates/images/no-thumb.png',
			'/templates/js/jplist.core.min.js',
			'/templates/js/jplist.filter-toggle-bundle.min.js',
			'/templates/js/jplist.pagination-bundle.min.js',
			'/templates/js/jplist.sort-bundle.min.js',
			'/templates/js/flexisel.min.js',
			'/smallads.class.php',
			'/smallads.php',
			'/smallads_begin.php'
		];
		self::$delete_old_folders_list = [
			'/controllers/categories'
		];

		$this->database_columns_to_add = [
			[
				'table_name' => PREFIX . 'smallads',
				'columns' => [
					'id_category' => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
					'rewrited_title' => ['type' => 'string', 'length' => 255, 'default' => "''"],
					'summary' => ['type' => 'text', 'length' => 65000],
					'brand' => ['type' => 'string', 'length' => 255],
					'completed' => ['type' => 'boolean', 'notnull' => 1, 'default' => 0],
					'archived' => ['type' => 'boolean', 'notnull' => 1, 'default' => 0],
					'location' => ['type' => 'text', 'length' => 65000],
					'other_location' => ['type' => 'string', 'length' => 255],
					'views_number' => ['type' => 'integer', 'length' => 11, 'default' => 0],
					'displayed_author_email' => ['type' => 'boolean', 'notnull' => 1, 'default' => 0],
					'custom_author_email' => ['type' => 'string', 'length' => 255, 'default' => "''"],
					'displayed_author_pm' => ['type' => 'boolean', 'notnull' => 1, 'default' => 1],
					'displayed_author_name' => ['type' => 'boolean', 'notnull' => 1, 'default' => 0],
					'custom_author_name' => ['type' => 'string', 'length' => 255, 'default' => "''"],
					'displayed_author_phone' => ['type' => 'boolean', 'notnull' => 1, 'default' => 0],
					'author_phone' => ['type' => 'string', 'length' => 25, 'default' => "''"],
					'publishing_start_date' => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
					'publishing_end_date' => ['type' => 'integer', 'length' => 11, 'notnull' => 1, 'default' => 0],
					'sources' => ['type' => 'text', 'length' => 65000],
					'carousel' => ['type' => 'text', 'length' => 65000]
				]
			]
		];

		$this->database_columns_to_delete = [
			[
				'table_name' => PREFIX . 'smallads',
				'columns' => ['cat_id', 'links_flag', 'shipping', 'vid', 'id_updated', 'date_approved']
			]
		];

		$this->database_keys_to_add = [
			[
				'table_name' => PREFIX . 'smallads',
				'keys' => [
					'title'       => true,
					'content'     => true,
					'summary'     => true,
					'id_category' => true
				]
			]
		];

		$this->database_columns_to_modify = [
			[
				'table_name' => PREFIX . 'smallads',
				'columns' => [
					'contents'     => 'content MEDIUMTEXT',
					'description'  => 'summary TEXT',
					'picture'      => 'thumbnail_url VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 0',
					'type'         => 'smallad_type VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL',
					'id_created'   => 'author_user_id INT(11) NOT NULL DEFAULT 0',
					'approved'     => 'published INT(1) NOT NULL DEFAULT 0',
					'date_created' => 'creation_date INT(11) NOT NULL DEFAULT 0',
					'publication_start_date' => 'publishing_start_date INT(11) NOT NULL DEFAULT 0',
					'publication_end_date' => 'publishing_end_date INT(11) NOT NULL DEFAULT 0',
					'date_updated' => 'update_date INT(11) NOT NULL DEFAULT 0',
					'updated_date' => 'update_date INT(11) NOT NULL DEFAULT 0'
				]
			],
			[
				'table_name' => PREFIX . 'smallads_cats',
				'columns' => [
					'image' => 'thumbnail VARCHAR(255) NOT NULL DEFAULT ""'
				]
			]
		];
	}

	public function execute(): void
	{
		parent::execute();
		if (ModulesManager::is_module_installed('smallads'))
		{
			$tables = $this->db_utils->list_tables(true);

			if (!in_array(PREFIX . 'smallads_cats', $tables))
			{
				$this->create_smallads_cats_table();
				$this->insert_smallads_cats_data();
			}

			if (in_array(PREFIX . 'smallads', $tables))
            {
				$this->update_smallads_table();
            }

			$this->delete_old_mini_menu();
			self::pics_to_upload();
		}
	}

	private function create_smallads_cats_table(): void
	{
		RichCategory::create_categories_table(PREFIX . 'smallads_cats');
	}

	private function insert_smallads_cats_data(): void
	{
		$messages = LangLoader::get('install', 'smallads');
		$this->querier->insert(PREFIX . 'smallads_cats', [
			'id' => 1,
			'id_parent' => 0,
			'c_order' => 1,
			'auth' => '',
			'rewrited_name' => Url::encode_rewrite($messages['default.category.name']),
			'name' => $messages['default.category.name'],
			'description' => $messages['default.category.description'],
			'image' => '/smallads/smallads.png'
		]);
	}

	private function update_smallads_table(): void
	{
		$folder = new Folder(PATH_TO_ROOT . '/modules/smallads/pics/');
		if ($folder->exists())
		{
			$messages = LangLoader::get('install', 'smallads');
			$result = $this->querier->select_rows(PREFIX . 'smallads', ['id', 'title']);
			while ($row = $result->fetch())
            {
				$this->querier->update(PREFIX . 'smallads', [
					'rewrited_title' => Url::encode_rewrite($row['title']),
					'smallad_type' => Url::encode_rewrite($messages['default.smallad.type']),
					'id_category' => 1,
				], 'WHERE id = :id', ['id' => $row['id']]);
			}
			$result->dispose();
		}
	}

	private function delete_old_mini_menu(): void
	{
		$menu_id = 0;
		try
        {
			$menu_id = $this->querier->get_column_value(DB_TABLE_MENUS, 'id', 'WHERE title = "smallads/SmalladsModuleMiniMenu"');
		}
        catch (RowNotFoundException $e) {}

		if ($menu_id)
		{
			$menu = MenuService::load($menu_id);
			MenuService::delete($menu);
			MenuService::generate_cache();
		}
	}

	private static function pics_to_upload(): void
	{
		// Move pics content to upload and delete pics
		$source = PATH_TO_ROOT . '/modules/smallads/pics/';
		$folder = new Folder($source);
		if ($folder->exists())
		{
			$dest = PATH_TO_ROOT . '/upload/';
			if (is_dir($source))
            {
				if ($dh = opendir($source))
                {
					while (($file = readdir($dh)) !== false)
                    {
						if ($file != '.' && $file != '..')
                        {
							rename($source . $file, $dest . $file);
						}
					}
					closedir($dh);
				}
			}
			$folder->delete();

			// update thumbnail_url files to /upload/files
			$result = PersistenceContext::get_querier()->select_rows(PREFIX . 'smallads', ['id', 'thumbnail_url']);
			while ($row = $result->fetch())
            {
				if ($row['thumbnail_url'] != "")
                {
					PersistenceContext::get_querier()->update(PREFIX . 'smallads', [
						'thumbnail_url' => '/upload/' . $row['thumbnail_url'],
					], 'WHERE id = :id', ['id' => $row['id']]);
				}
                else
                {
					PersistenceContext::get_querier()->update(PREFIX . 'smallads', [
						'thumbnail_url' => '/smallads/templates/images/no-thumb.webp',
					], 'WHERE id = :id', ['id' => $row['id']]);
				}
			}
			$result->dispose();
		}
	}
}
?>
