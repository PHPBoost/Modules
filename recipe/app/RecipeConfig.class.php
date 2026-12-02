<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 02
 * @since       PHPBoost 6.0 - 2022 08 26
 */

class RecipeConfig extends AbstractConfigData
{
	const CATEGORIES_PER_PAGE      = 'categories_per_page';
	const CATEGORIES_PER_ROW       = 'categories_per_row';
	const ITEMS_PER_PAGE           = 'items_per_page';
	const ITEMS_PER_ROW            = 'items_per_row';
	const ITEMS_DEFAULT_SORT_FIELD = 'items_default_sort_field';
	const ITEMS_DEFAULT_SORT_MODE  = 'items_default_sort_mode';

	const DEFAULT_CONTENT = 'default_content';

	const SUMMARY_DISPLAYED_TO_GUESTS = 'summary_displayed_to_guests';
	const AUTHOR_DISPLAYED            = 'author_displayed';
	const VIEWS_NB_ENABLED            = 'views_nb_enabled';
	const ROOT_CATEGORY_DESCRIPTION   = 'root_category_description';
	const SORT_TYPE                   = 'sort_type';
	const AUTHORIZATIONS              = 'authorizations';

	const DISPLAY_TYPE = 'display_type';
	const GRID_VIEW    = 'grid_view';
	const TABLE_VIEW   = 'table_view';

	const DEFERRED_OPERATIONS = 'deferred_operations';

	const AUTO_CUT_CHARACTERS_NUMBER = 'auto_cut_characters_number';

	public function get_categories_per_page(): int
	{
		return $this->get_property(self::CATEGORIES_PER_PAGE);
	}

	public function set_categories_per_page(int $value): void
	{
		$this->set_property(self::CATEGORIES_PER_PAGE, $value);
	}

	public function get_categories_per_row(): int
	{
		return $this->get_property(self::CATEGORIES_PER_ROW);
	}

	public function set_categories_per_row(int $value): void
	{
		$this->set_property(self::CATEGORIES_PER_ROW, $value);
	}

	public function get_items_per_page(): int
	{
		return $this->get_property(self::ITEMS_PER_PAGE);
	}

	public function set_items_per_page(int $value): void
	{
		$this->set_property(self::ITEMS_PER_PAGE, $value);
	}

	public function get_items_per_row(): int
	{
		return $this->get_property(self::ITEMS_PER_ROW);
	}

	public function set_items_per_row(int $value): void
	{
		$this->set_property(self::ITEMS_PER_ROW, $value);
	}

	public function get_display_type(): string
	{
		return $this->get_property(self::DISPLAY_TYPE);
	}

	public function set_display_type(string $value): void
	{
		$this->set_property(self::DISPLAY_TYPE, $value);
	}

	public function get_items_default_sort_field(): string
	{
		return $this->get_property(self::ITEMS_DEFAULT_SORT_FIELD);
	}

	public function set_items_default_sort_field(string $value): void
	{
		$this->set_property(self::ITEMS_DEFAULT_SORT_FIELD, $value);
	}

	public function get_items_default_sort_mode(): string
	{
		return $this->get_property(self::ITEMS_DEFAULT_SORT_MODE);
	}

	public function set_items_default_sort_mode(string $value): void
	{
		$this->set_property(self::ITEMS_DEFAULT_SORT_MODE, $value);
	}

	public function get_default_content(): string
	{
		return $this->get_property(self::DEFAULT_CONTENT);
	}

	public function set_default_content(string $value): void
	{
		$this->set_property(self::DEFAULT_CONTENT, $value);
	}

	public function display_summary_to_guests(): void
	{
		$this->set_property(self::SUMMARY_DISPLAYED_TO_GUESTS, true);
	}

	public function hide_summary_to_guests(): void
	{
		$this->set_property(self::SUMMARY_DISPLAYED_TO_GUESTS, false);
	}

	public function is_summary_displayed_to_guests(): bool
	{
		return $this->get_property(self::SUMMARY_DISPLAYED_TO_GUESTS);
	}

	public function display_author(): void
	{
		$this->set_property(self::AUTHOR_DISPLAYED, true);
	}

	public function hide_author(): void
	{
		$this->set_property(self::AUTHOR_DISPLAYED, false);
	}

	public function is_author_displayed(): bool
	{
		return $this->get_property(self::AUTHOR_DISPLAYED);
	}

	public function get_enabled_views_number(): bool
	{
		return $this->get_property(self::VIEWS_NB_ENABLED);
	}

	public function set_enabled_views_number(bool $views_nb_enabled): void
	{
		$this->set_property(self::VIEWS_NB_ENABLED, $views_nb_enabled);
	}

	public function get_root_category_description(): string
	{
		return $this->get_property(self::ROOT_CATEGORY_DESCRIPTION);
	}

	public function set_root_category_description(string $value): void
	{
		$this->set_property(self::ROOT_CATEGORY_DESCRIPTION, $value);
	}

	public function get_sort_type(): string
	{
		return $this->get_property(self::SORT_TYPE);
	}

	public function set_sort_type(string $value): void
	{
		$this->set_property(self::SORT_TYPE, $value);
	}

	public function is_sort_type_date(): bool
	{
		return $this->get_property(self::SORT_TYPE) == RecipeItem::SORT_DATE || $this->get_property(self::SORT_TYPE) == RecipeItem::SORT_UPDATE_DATE;
	}

	public function is_sort_type_views_numbers(): bool
	{
		return $this->get_property(self::SORT_TYPE) == RecipeItem::SORT_VIEWS_NUMBER;
	}

	public function is_sort_type_notation(): bool
	{
		return $this->get_property(self::SORT_TYPE) == RecipeItem::SORT_NOTATION;
	}

	public function get_authorizations(): array
	{
		return $this->get_property(self::AUTHORIZATIONS);
	}

	public function set_authorizations(array $authorizations): void
	{
		$this->set_property(self::AUTHORIZATIONS, $authorizations);
	}

	public function get_deferred_operations(): array
	{
		return $this->get_property(self::DEFERRED_OPERATIONS);
	}

	public function set_deferred_operations(array $deferred_operations): void
	{
		$this->set_property(self::DEFERRED_OPERATIONS, $deferred_operations);
	}

	public function get_auto_cut_characters_number(): int
	{
		return $this->get_property(self::AUTO_CUT_CHARACTERS_NUMBER);
	}

	public function set_auto_cut_characters_number(int $number): void
	{
		$this->set_property(self::AUTO_CUT_CHARACTERS_NUMBER, $number);
	}

	public function get_default_values(): array
	{
		return [
			self::CATEGORIES_PER_PAGE 		  => 10,
			self::CATEGORIES_PER_ROW  		  => 3,
			self::ITEMS_PER_PAGE 			  => 15,
			self::ITEMS_PER_ROW 			  => 2,
			self::DISPLAY_TYPE 				  => self::GRID_VIEW,
			self::ITEMS_DEFAULT_SORT_FIELD 	  => RecipeItem::SORT_UPDATE_DATE,
			self::ITEMS_DEFAULT_SORT_MODE  	  => RecipeItem::DESC,
			self::DEFAULT_CONTENT 			  => '',
			self::SUMMARY_DISPLAYED_TO_GUESTS => false,
			self::AUTHOR_DISPLAYED 			  => true,
			self::VIEWS_NB_ENABLED 			  => false,
			self::ROOT_CATEGORY_DESCRIPTION   => CategoriesService::get_default_root_category_description('recipe'),
			self::SORT_TYPE 				  => RecipeItem::SORT_VIEWS_NUMBER,
			self::AUTO_CUT_CHARACTERS_NUMBER  => 128,
			self::AUTHORIZATIONS 			  => ['r-1' => 1, 'r0' => 5, 'r1' => 21],
			self::DEFERRED_OPERATIONS 		  => []
        ];
	}

	/**
	 * Returns the configuration.
	 * @return RecipeConfig
	 */
	public static function load(): self
	{
		return ConfigManager::load(self::class, 'recipe', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('recipe', self::load(), 'config');
	}
}
?>
