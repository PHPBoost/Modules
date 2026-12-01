<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 4.1 - 2015 02 02
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class MediaConfig extends AbstractConfigData
{
	const CATEGORIES_PER_PAGE        = 'categories_per_page';
	const CATEGORIES_PER_ROW         = 'categories_per_row';
	const ITEMS_PER_PAGE             = 'items_per_page';
	const ITEMS_PER_ROW              = 'items_per_row';
	const CHARACTERS_NUMBER_TO_CUT   = 'characters_number_to_cut';
	const AUTHOR_DISPLAYED           = 'author_displayed';
	const MAX_VIDEO_WIDTH            = 'max_video_width';
	const MAX_VIDEO_HEIGHT           = 'max_video_height';
	const ROOT_CATEGORY_DESCRIPTION  = 'root_category_description';
	const ROOT_CATEGORY_CONTENT_TYPE = 'root_category_content_type';
	const AUTHORIZATIONS             = 'authorizations';

	const DISPLAY_TYPE = 'display_type';
	const GRID_VIEW    = 'grid_view';
	const LIST_VIEW    = 'list_view';

	const CONTENT_TYPE_MUSIC_AND_VIDEO = 0;
	const CONTENT_TYPE_MUSIC           = 1;
	const CONTENT_TYPE_VIDEO           = 2;

	const PEERTUBE_CONSTANT = '';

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

	public function set_display_type(string $display_type): void
	{
		$this->set_property(self::DISPLAY_TYPE, $display_type);
	}

	public function get_characters_number_to_cut(): int
	{
		return $this->get_property(self::CHARACTERS_NUMBER_TO_CUT);
	}

	public function set_characters_number_to_cut(int $number): void
	{
		$this->set_property(self::CHARACTERS_NUMBER_TO_CUT, $number);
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

	public function get_max_video_width(): int
	{
		return $this->get_property(self::MAX_VIDEO_WIDTH);
	}

	public function set_max_video_width(int $value): void
	{
		$this->set_property(self::MAX_VIDEO_WIDTH, $value);
	}

	public function get_max_video_height(): int
	{
		return $this->get_property(self::MAX_VIDEO_HEIGHT);
	}

	public function set_max_video_height(int $value): void
	{
		$this->set_property(self::MAX_VIDEO_HEIGHT, $value);
	}

	public function get_root_category_description(): string
	{
		return $this->get_property(self::ROOT_CATEGORY_DESCRIPTION);
	}

	public function set_root_category_description(string $value): void
	{
		$this->set_property(self::ROOT_CATEGORY_DESCRIPTION, $value);
	}

	public function get_root_category_content_type(): string
	{
		return $this->get_property(self::ROOT_CATEGORY_CONTENT_TYPE);
	}

	public function set_root_category_content_type(string $value): void
	{
		$this->set_property(self::ROOT_CATEGORY_CONTENT_TYPE, $value);
	}

	public function is_root_category_content_type_music_and_video(): bool
	{
		return $this->get_property(self::ROOT_CATEGORY_CONTENT_TYPE) == self::CONTENT_TYPE_MUSIC_AND_VIDEO;
	}

	public function is_root_category_content_type_music(): bool
	{
		return $this->get_property(self::ROOT_CATEGORY_CONTENT_TYPE) == self::CONTENT_TYPE_MUSIC;
	}

	public function is_root_category_content_type_video(): bool
	{
		return $this->get_property(self::ROOT_CATEGORY_CONTENT_TYPE) == self::CONTENT_TYPE_VIDEO;
	}

	public function get_authorizations(): array
	{
		return $this->get_property(self::AUTHORIZATIONS);
	}

	public function set_authorizations(array $authorizations): void
	{
		$this->set_property(self::AUTHORIZATIONS, $authorizations);
	}

	public function get_peertube_constant(): string
	{
		return $this->get_property(self::PEERTUBE_CONSTANT);
	}

	public function set_peertube_constant(string $value): void
	{
		$this->set_property(self::PEERTUBE_CONSTANT, $value);
	}

	public function get_default_values(): array
	{
		return [
			self::CATEGORIES_PER_PAGE        => 10,
			self::CATEGORIES_PER_ROW         => 2,
			self::ITEMS_PER_PAGE             => 25,
			self::ITEMS_PER_ROW              => 2,
			self::DISPLAY_TYPE               => self::GRID_VIEW,
			self::CHARACTERS_NUMBER_TO_CUT   => 128,
			self::AUTHOR_DISPLAYED           => true,
			self::MAX_VIDEO_WIDTH            => 900,
			self::MAX_VIDEO_HEIGHT           => 570,
			self::ROOT_CATEGORY_DESCRIPTION  => CategoriesService::get_default_root_category_description('media'),
			self::ROOT_CATEGORY_CONTENT_TYPE => self::CONTENT_TYPE_MUSIC_AND_VIDEO,
			self::AUTHORIZATIONS             => ['r-1' => 1, 'r0' => 5, 'r1' => 21],
			self::PEERTUBE_CONSTANT          => 'https://peertube.fr'
		];
	}

	/**
	 * Returns the configuration.
	 * @return MediaConfig
	 */
	public static function load(): self
	{
		return ConfigManager::load(self::class, 'media', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('media', self::load(), 'config');
	}
}
?>
