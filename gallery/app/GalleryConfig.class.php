<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 4.0 - 2013 06 30
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class GalleryConfig extends AbstractConfigData
{
	const MINI_MAX_WIDTH  = 'mini_max_width';
	const MINI_MAX_HEIGHT = 'mini_max_height';
	const MAX_WIDTH       = 'max_width';
	const MAX_HEIGHT      = 'max_height';
	const MAX_WEIGHT      = 'max_weight';
	const QUALITY         = 'quality';
	const LOGO_ENABLED    = 'logo_enabled';
	const LOGO                       = 'logo';
	const LOGO_TRANSPARENCY          = 'logo_transparency';
	const LOGO_HORIZONTAL_DISTANCE   = 'logo_horizontal_distance';
	const LOGO_VERTICAL_DISTANCE     = 'logo_vertical_distance';
	const CATEGORIES_NUMBER_PER_PAGE = 'categories_number_per_page';
	const COLUMNS_NUMBER            = 'columns_number';
	const PICS_NUMBER_PER_PAGE      = 'pics_number_per_page';
	const TITLE_ENABLED             = 'title_enabled';
	const NOTES_NUMBER_DISPLAYED    = 'notes_number_displayed';
	const VIEWS_COUNTER_ENABLED     = 'views_counter_enabled';
	const AUTHOR_DISPLAYED          = 'author_displayed';
	const MEMBER_MAX_PICS_NUMBER    = 'member_max_pics_number';
	const MODERATOR_MAX_PICS_NUMBER = 'moderator_max_pics_number';
	const PICS_ENLARGEMENT_MODE     = 'pics_enlargement_mode';
	const SCROLL_TYPE               = 'scroll_type';
	const PICS_NUMBER_IN_MINI       = 'pics_number_in_mini';
	const MINI_PICS_SPEED           = 'mini_pics_speed';
	const AUTHORIZATIONS            = 'authorizations';

	//Pics enlargement modes
	const NEW_PAGE    = 'new_page';
	const RESIZE      = 'resize';
	const POPUP       = 'popup';
	const FULL_SCREEN = 'full_screen';

	//Scroll types
	const STATIC_SCROLL             = 'static_scroll';
	const VERTICAL_DYNAMIC_SCROLL   = 'vertical_dynamic_scroll';
	const HORIZONTAL_DYNAMIC_SCROLL = 'horizontal_dynamic_scroll';
	const NO_SCROLL                 = 'no_scroll';

	public function get_mini_max_width(): int
	{
		return $this->get_property(self::MINI_MAX_WIDTH);
	}

	public function set_mini_max_width(int $value): void
	{
		$this->set_property(self::MINI_MAX_WIDTH, $value);
	}

	public function get_mini_max_height(): int
	{
		return $this->get_property(self::MINI_MAX_HEIGHT);
	}

	public function set_mini_max_height(int $value): void
	{
		$this->set_property(self::MINI_MAX_HEIGHT, $value);
	}

	public function get_max_width(): int
	{
		return $this->get_property(self::MAX_WIDTH);
	}

	public function set_max_width(int $value): void
	{
		$this->set_property(self::MAX_WIDTH, $value);
	}

	public function get_max_height(): int
	{
		return $this->get_property(self::MAX_HEIGHT);
	}

	public function set_max_height(int $value): void
	{
		$this->set_property(self::MAX_HEIGHT, $value);
	}

	public function get_max_weight(): int
	{
		return $this->get_property(self::MAX_WEIGHT);
	}

	public function set_max_weight(int $value): void
	{
		$this->set_property(self::MAX_WEIGHT, $value);
	}

	public function get_quality(): int
	{
		return $this->get_property(self::QUALITY);
	}

	public function set_quality(int $value): void
	{
		$this->set_property(self::QUALITY, $value);
	}

	public function enable_logo(): void
	{
		$this->set_property(self::LOGO_ENABLED, true);
	}

	public function disable_logo(): void
	{
		$this->set_property(self::LOGO_ENABLED, false);
	}

	public function is_logo_enabled(): bool
	{
		return $this->get_property(self::LOGO_ENABLED);
	}

	public function get_logo(): string
	{
		return $this->get_property(self::LOGO);
	}

	public function set_logo(string $value): void
	{
		$this->set_property(self::LOGO, $value);
	}

	public function get_logo_transparency(): int
	{
		return $this->get_property(self::LOGO_TRANSPARENCY);
	}

	public function set_logo_transparency(int $value): void
	{
		$this->set_property(self::LOGO_TRANSPARENCY, $value);
	}

	public function get_logo_horizontal_distance(): int
	{
		return $this->get_property(self::LOGO_HORIZONTAL_DISTANCE);
	}

	public function set_logo_horizontal_distance(int $value): void
	{
		$this->set_property(self::LOGO_HORIZONTAL_DISTANCE, $value);
	}

	public function get_logo_vertical_distance(): int
	{
		return $this->get_property(self::LOGO_VERTICAL_DISTANCE);
	}

	public function set_logo_vertical_distance(int $value): void
	{
		$this->set_property(self::LOGO_VERTICAL_DISTANCE, $value);
	}

	public function get_categories_number_per_page(): int
	{
		return $this->get_property(self::CATEGORIES_NUMBER_PER_PAGE);
	}

	public function set_categories_number_per_page(int $value): void
	{
		$this->set_property(self::CATEGORIES_NUMBER_PER_PAGE, $value);
	}

	public function get_columns_number(): int
	{
		return $this->get_property(self::COLUMNS_NUMBER);
	}

	public function set_columns_number(int $value): void
	{
		$this->set_property(self::COLUMNS_NUMBER, $value);
	}

	public function get_pics_number_per_page(): int
	{
		return $this->get_property(self::PICS_NUMBER_PER_PAGE);
	}

	public function set_pics_number_per_page(int $value): void
	{
		$this->set_property(self::PICS_NUMBER_PER_PAGE, $value);
	}

	public function enable_title(): void
	{
		$this->set_property(self::TITLE_ENABLED, true);
	}

	public function disable_title(): void
	{
		$this->set_property(self::TITLE_ENABLED, false);
	}

	public function is_title_enabled(): bool
	{
		return $this->get_property(self::TITLE_ENABLED);
	}

	public function display_notes_number(): void
	{
		$this->set_property(self::NOTES_NUMBER_DISPLAYED, true);
	}

	public function hide_notes_number(): void
	{
		$this->set_property(self::NOTES_NUMBER_DISPLAYED, false);
	}

	public function are_notes_number_displayed(): bool
	{
		return $this->get_property(self::NOTES_NUMBER_DISPLAYED);
	}

	public function enable_views_counter(): void
	{
		$this->set_property(self::VIEWS_COUNTER_ENABLED, true);
	}

	public function disable_views_counter(): void
	{
		$this->set_property(self::VIEWS_COUNTER_ENABLED, false);
	}

	public function is_views_counter_enabled(): bool
	{
		return $this->get_property(self::VIEWS_COUNTER_ENABLED);
	}

	public function enable_author_display(): void
	{
		$this->set_property(self::AUTHOR_DISPLAYED, true);
	}

	public function disable_author_display(): void
	{
		$this->set_property(self::AUTHOR_DISPLAYED, false);
	}

	public function is_author_displayed(): bool
	{
		return $this->get_property(self::AUTHOR_DISPLAYED);
	}

	public function get_member_max_pics_number(): int
	{
		return $this->get_property(self::MEMBER_MAX_PICS_NUMBER);
	}

	public function set_member_max_pics_number(int $value): void
	{
		$this->set_property(self::MEMBER_MAX_PICS_NUMBER, $value);
	}

	public function get_moderator_max_pics_number(): int
	{
		return $this->get_property(self::MODERATOR_MAX_PICS_NUMBER);
	}

	public function set_moderator_max_pics_number(int $value): void
	{
		$this->set_property(self::MODERATOR_MAX_PICS_NUMBER, $value);
	}

	public function get_pics_enlargement_mode(): string
	{
		return $this->get_property(self::PICS_ENLARGEMENT_MODE);
	}

	public function set_pics_enlargement_mode(string $value): void
	{
		$this->set_property(self::PICS_ENLARGEMENT_MODE, $value);
	}

	public function get_scroll_type(): string
	{
		return $this->get_property(self::SCROLL_TYPE);
	}

	public function set_scroll_type(string $value): void
	{
		$this->set_property(self::SCROLL_TYPE, $value);
	}

	public function get_pics_number_in_mini(): int
	{
		return $this->get_property(self::PICS_NUMBER_IN_MINI);
	}

	public function set_pics_number_in_mini(int $value): void
	{
		$this->set_property(self::PICS_NUMBER_IN_MINI, $value);
	}

	public function get_mini_pics_speed(): int
	{
		return $this->get_property(self::MINI_PICS_SPEED);
	}

	public function set_mini_pics_speed(int $value): void
	{
		$this->set_property(self::MINI_PICS_SPEED, $value);
	}

	public function get_authorizations(): array
	{
		return $this->get_property(self::AUTHORIZATIONS);
	}

	public function set_authorizations(array $array): void
	{
		$this->set_property(self::AUTHORIZATIONS, $array);
	}

	public function get_default_values(): array
	{
		return [
			self::MINI_MAX_WIDTH  => 150,
			self::MINI_MAX_HEIGHT => 150,
			self::MAX_WIDTH       => 1920,
			self::MAX_HEIGHT      => 1080,
			self::MAX_WEIGHT      => 1536,
			self::QUALITY         => 80,
			self::LOGO_ENABLED             => true,
			self::LOGO                     => 'protect.png',
			self::LOGO_TRANSPARENCY        => 40,
			self::LOGO_HORIZONTAL_DISTANCE => 5,
			self::LOGO_VERTICAL_DISTANCE   => 5,
			self::CATEGORIES_NUMBER_PER_PAGE => 10,
			self::COLUMNS_NUMBER             => 4,
			self::PICS_NUMBER_PER_PAGE       => 16,
			self::TITLE_ENABLED              => true,
			self::NOTES_NUMBER_DISPLAYED     => true,
			self::VIEWS_COUNTER_ENABLED      => true,
			self::AUTHOR_DISPLAYED           => true,
			self::MEMBER_MAX_PICS_NUMBER     => 10,
			self::MODERATOR_MAX_PICS_NUMBER  => 25,
			self::PICS_ENLARGEMENT_MODE      => self::FULL_SCREEN,
			self::SCROLL_TYPE                => self::VERTICAL_DYNAMIC_SCROLL,
			self::PICS_NUMBER_IN_MINI        => 6,
			self::MINI_PICS_SPEED            => 6,
			self::AUTHORIZATIONS => ['r-1' => 1, 'r0' => 3, 'r1' => 19]
		];
	}

	/**
	 * Returns the configuration.
	 * @return GalleryConfig
	 */
	public static function load(): GalleryConfig
	{
		return ConfigManager::load(self::class, 'gallery', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('gallery', self::load(), 'config');
	}
}
?>
