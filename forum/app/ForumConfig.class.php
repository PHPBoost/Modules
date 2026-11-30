<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 29
 * @since       PHPBoost 4.1 - 2014 09 11
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
*/

class ForumConfig extends AbstractConfigData
{
	const FORUM_NAME                                = 'forum_name';
	const NUMBER_TOPICS_PER_PAGE                    = 'number_topics_per_page';
	const NUMBER_MESSAGES_PER_PAGE                  = 'number_messages_per_page';
	const READ_MESSAGES_STORAGE_DURATION            = 'read_messages_storage_duration';
	const MAX_TOPIC_NUMBER_IN_FAVORITE              = 'max_topic_number_in_favorite';
	const EDIT_MARK_ENABLED                         = 'edit_mark_enabled';
	const MULTIPLE_POSTS_ALLOWED                    = 'multiple_posts_allowed';
	const CONNEXION_FORM_DISPLAYED                  = 'connexion_form_displayed';
	const LEFT_COLUMN_DISABLED                      = 'left_column_disabled';
	const RIGHT_COLUMN_DISABLED                     = 'right_column_disabled';
	const MESSAGE_BEFORE_TOPIC_TITLE_DISPLAYED      = 'message_before_topic_title_displayed';
	const MESSAGE_BEFORE_TOPIC_TITLE                = 'message_before_topic_title';
	const MESSAGE_WHEN_TOPIC_IS_UNSOLVED            = 'message_when_topic_is_unsolved';
	const MESSAGE_WHEN_TOPIC_IS_SOLVED              = 'message_when_topic_is_solved';
	const MESSAGE_BEFORE_TOPIC_TITLE_ICON_DISPLAYED = 'message_before_topic_title_icon_displayed';
	const AUTHORIZATIONS                            = 'authorizations';
	const DISPLAY_THUMBNAILS                        = 'display_thumbnail';

	public function get_forum_name(): string
	{
		return $this->get_property(self::FORUM_NAME);
	}

	public function set_forum_name(string $value): void
	{
		$this->set_property(self::FORUM_NAME, $value);
	}

	public function get_number_topics_per_page(): int
	{
		return $this->get_property(self::NUMBER_TOPICS_PER_PAGE);
	}

	public function set_number_topics_per_page(int $value): void
	{
		$this->set_property(self::NUMBER_TOPICS_PER_PAGE, $value);
	}

	public function get_number_messages_per_page(): int
	{
		return $this->get_property(self::NUMBER_MESSAGES_PER_PAGE);
	}

	public function set_number_messages_per_page(int $value): void
	{
		$this->set_property(self::NUMBER_MESSAGES_PER_PAGE, $value);
	}

	public function get_read_messages_storage_duration(): int
	{
		return $this->get_property(self::READ_MESSAGES_STORAGE_DURATION);
	}

	public function set_read_messages_storage_duration(int $value): void
	{
		$this->set_property(self::READ_MESSAGES_STORAGE_DURATION, $value);
	}

	public function get_max_topic_number_in_favorite(): int
	{
		return $this->get_property(self::MAX_TOPIC_NUMBER_IN_FAVORITE);
	}

	public function set_max_topic_number_in_favorite(int $value): void
	{
		$this->set_property(self::MAX_TOPIC_NUMBER_IN_FAVORITE, $value);
	}

	public function enable_edit_mark(): void
	{
		$this->set_property(self::EDIT_MARK_ENABLED, true);
	}

	public function disable_edit_mark(): void
	{
		$this->set_property(self::EDIT_MARK_ENABLED, false);
	}

	public function is_edit_mark_enabled(): bool
	{
		return $this->get_property(self::EDIT_MARK_ENABLED);
	}

	public function allow_multiple_posts(): void
	{
		$this->set_property(self::MULTIPLE_POSTS_ALLOWED, true);
	}

	public function forbid_multiple_posts(): void
	{
		$this->set_property(self::MULTIPLE_POSTS_ALLOWED, false);
	}

	public function are_multiple_posts_allowed(): bool
	{
		return $this->get_property(self::MULTIPLE_POSTS_ALLOWED);
	}

	public function display_thumbnails(): void
	{
		$this->set_property(self::DISPLAY_THUMBNAILS, true);
	}

	public function hide_thumbnails(): void
	{
		$this->set_property(self::DISPLAY_THUMBNAILS, false);
	}

	public function are_thumbnails_displayed(): bool
	{
		return $this->get_property(self::DISPLAY_THUMBNAILS);
	}

	public function display_connexion_form(): void
	{
		$this->set_property(self::CONNEXION_FORM_DISPLAYED, true);
	}

	public function hide_connexion_form(): void
	{
		$this->set_property(self::CONNEXION_FORM_DISPLAYED, false);
	}

	public function is_connexion_form_displayed(): bool
	{
		return $this->get_property(self::CONNEXION_FORM_DISPLAYED);
	}

	public function disable_left_column(): void
	{
		$this->set_property(self::LEFT_COLUMN_DISABLED, true);
	}

	public function enable_left_column(): void
	{
		$this->set_property(self::LEFT_COLUMN_DISABLED, false);
	}

	public function is_left_column_disabled(): bool
	{
		return $this->get_property(self::LEFT_COLUMN_DISABLED);
	}

	public function disable_right_column(): void
	{
		$this->set_property(self::RIGHT_COLUMN_DISABLED, true);
	}

	public function enable_right_column(): void
	{
		$this->set_property(self::RIGHT_COLUMN_DISABLED, false);
	}

	public function is_right_column_disabled(): bool
	{
		return $this->get_property(self::RIGHT_COLUMN_DISABLED);
	}

	public function display_message_before_topic_title(): void
	{
		$this->set_property(self::MESSAGE_BEFORE_TOPIC_TITLE_DISPLAYED, true);
	}

	public function hide_message_before_topic_title(): void
	{
		$this->set_property(self::MESSAGE_BEFORE_TOPIC_TITLE_DISPLAYED, false);
	}

	public function is_message_before_topic_title_displayed(): bool
	{
		return $this->get_property(self::MESSAGE_BEFORE_TOPIC_TITLE_DISPLAYED);
	}

	public function get_message_before_topic_title(): bool
	{
		return $this->get_property(self::MESSAGE_BEFORE_TOPIC_TITLE);
	}

	public function set_message_before_topic_title(bool $value): void
	{
		$this->set_property(self::MESSAGE_BEFORE_TOPIC_TITLE, $value);
	}

	public function get_message_when_topic_is_unsolved(): string
	{
		return $this->get_property(self::MESSAGE_WHEN_TOPIC_IS_UNSOLVED);
	}

	public function set_message_when_topic_is_unsolved(string $value)
	{
		$this->set_property(self::MESSAGE_WHEN_TOPIC_IS_UNSOLVED, $value);
	}

	public function get_message_when_topic_is_solved(): string
	{
		return $this->get_property(self::MESSAGE_WHEN_TOPIC_IS_SOLVED);
	}

	public function set_message_when_topic_is_solved(string $value): void
	{
		$this->set_property(self::MESSAGE_WHEN_TOPIC_IS_SOLVED, $value);
	}

	public function display_message_before_topic_title_icon(): void
	{
		$this->set_property(self::MESSAGE_BEFORE_TOPIC_TITLE_ICON_DISPLAYED, true);
	}

	public function hide_message_before_topic_title_icon(): void
	{
		$this->set_property(self::MESSAGE_BEFORE_TOPIC_TITLE_ICON_DISPLAYED, false);
	}

	public function is_message_before_topic_title_icon_displayed(): bool
	{
		return $this->get_property(self::MESSAGE_BEFORE_TOPIC_TITLE_ICON_DISPLAYED);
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
			self::FORUM_NAME                                => LangLoader::get_message('forum.config.default.forum.name', 'common', 'forum'),
			self::NUMBER_TOPICS_PER_PAGE                    => 20,
			self::NUMBER_MESSAGES_PER_PAGE                  => 15,
			self::READ_MESSAGES_STORAGE_DURATION            => 30,
			self::MAX_TOPIC_NUMBER_IN_FAVORITE              => 40,
			self::EDIT_MARK_ENABLED                         => true,
			self::MULTIPLE_POSTS_ALLOWED                    => true,
			self::CONNEXION_FORM_DISPLAYED                  => false,
			self::LEFT_COLUMN_DISABLED                      => false,
			self::RIGHT_COLUMN_DISABLED                     => false,
			self::MESSAGE_BEFORE_TOPIC_TITLE_DISPLAYED      => true,
			self::MESSAGE_BEFORE_TOPIC_TITLE                => LangLoader::get_message('forum.config.issue.status', 'common', 'forum'),
			self::MESSAGE_WHEN_TOPIC_IS_UNSOLVED            => LangLoader::get_message('forum.config.issue.status.unsolved', 'common', 'forum'),
			self::MESSAGE_WHEN_TOPIC_IS_SOLVED              => LangLoader::get_message('forum.config.issue.status.solved', 'common', 'forum'),
			self::MESSAGE_BEFORE_TOPIC_TITLE_ICON_DISPLAYED => true,
			self::AUTHORIZATIONS                            => ['r-1' => 129, 'r0' => 131, 'r1' => 139],
			self::DISPLAY_THUMBNAILS						=> false
		];
	}

	/**
	 * Returns the configuration.
	 * @return ForumConfig
	 */
	public static function load(): ForumConfig
	{
		return ConfigManager::load(self::class, 'forum', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('forum', self::load(), 'config');
	}
}
?>
