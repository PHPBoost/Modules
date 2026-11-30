<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 3.0 - 2011 02 01
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
*/

class GuestbookConfig extends AbstractConfigData
{
	const ITEMS_PER_PAGE                       = 'items_per_page';
	const FORBIDDEN_TAGS                       = 'forbidden_tags';
	const MAX_LINKS_NUMBER_PER_MESSAGE_ENABLED = 'max_links_number_per_message_enabled';
	const MAXIMUM_LINKS_MESSAGE                = 'maximum_links_message';
	const AUTHORIZATIONS                       = 'authorizations';

	public function get_items_per_page(): int
	{
		return $this->get_property(self::ITEMS_PER_PAGE);
	}

	/**
	 * @param int $value Number of items to display per page
	 */
	public function set_items_per_page(int $value): void
	{
		$this->set_property(self::ITEMS_PER_PAGE, $value);
	}

	public function get_forbidden_tags(): array
	{
		return $this->get_property(self::FORBIDDEN_TAGS);
	}

	/**
	 * @param string[] $array Array of forbidden tags
	 */
	public function set_forbidden_tags(array $array): void
	{
		$this->set_property(self::FORBIDDEN_TAGS, $array);
	}

	public function enable_max_links_number_per_message(): void
	{
        $this->set_property(self::MAX_LINKS_NUMBER_PER_MESSAGE_ENABLED, true);
	}

	public function disable_max_links_number_per_message(): void
	{
        $this->set_property(self::MAX_LINKS_NUMBER_PER_MESSAGE_ENABLED, false);
	}

	public function is_max_links_number_per_message_enabled(): bool
	{
        return $this->get_property(self::MAX_LINKS_NUMBER_PER_MESSAGE_ENABLED);
	}

	public function get_maximum_links_message(): int
	{
		return $this->get_property(self::MAXIMUM_LINKS_MESSAGE);
	}

	/**
	 * @param int $value Links number
	 */
	public function set_maximum_links_message(int $value): void
	{
		$this->set_property(self::MAXIMUM_LINKS_MESSAGE, $value);
	}

	public function get_authorizations(): array
	{
		return $this->get_property(self::AUTHORIZATIONS);
	}

	/**
	 * @params string[] $array Array of authorizations
	 */
	public function set_authorizations(array $array): void
	{
		$this->set_property(self::AUTHORIZATIONS, $array);
	}

	public function get_default_values(): array
	{
		return [
			self::ITEMS_PER_PAGE => 10,
			self::FORBIDDEN_TAGS => ['movie', 'sound', 'code', 'math', 'mail', 'html', 'feed'],
			self::MAX_LINKS_NUMBER_PER_MESSAGE_ENABLED => false,
			self::MAXIMUM_LINKS_MESSAGE => 1,
			self::AUTHORIZATIONS => ['r-1' => 1, 'r0' => 3, 'r1' => 7]
		];
	}

	/**
	 * Load the guestbook configuration.
	 * @return GuestbookConfig
	 */
	public static function load(): GuestbookConfig
	{
		return ConfigManager::load(self::class, 'guestbook', 'config');
	}

	/**
	 * Saves the guestbook configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('guestbook', self::load(), 'config');
	}
}
?>
