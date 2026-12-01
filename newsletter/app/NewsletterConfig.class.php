<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 3.0 - 2011 02 01 11
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class NewsletterConfig extends AbstractConfigData
{
	const MAIL_SENDER             = 'mail_sender';
	const NEWSLETTER_NAME         = 'newsletter_name';
	const DEFAULT_CONTENT         = 'default_content';
	const STREAMS_NUMBER_PER_PAGE = 'streams_number_per_page';
	const AUTHORIZATIONS          = 'authorizations';

	public function get_mail_sender(): string
	{
		return $this->get_property(self::MAIL_SENDER);
	}

	public function set_mail_sender(string $sender): void
	{
		$this->set_property(self::MAIL_SENDER, $sender);
	}

	public function get_newsletter_name(): string
	{
		return $this->get_property(self::NEWSLETTER_NAME);
	}

	public function set_newsletter_name(string $name): void
	{
		$this->set_property(self::NEWSLETTER_NAME, $name);
	}

	public function get_default_content(): string
	{
		return $this->get_property(self::DEFAULT_CONTENT);
	}

	public function set_default_content(string $value): void
	{
		$this->set_property(self::DEFAULT_CONTENT, $value);
	}

	public function get_streams_number_per_page(): int
	{
		return $this->get_property(self::STREAMS_NUMBER_PER_PAGE);
	}

	public function set_streams_number_per_page(int $value): void
	{
		$this->set_property(self::STREAMS_NUMBER_PER_PAGE, $value);
	}

	public function get_authorizations(): array
	{
		return $this->get_property(self::AUTHORIZATIONS);
	}

	public function set_authorizations(array $auth): void
	{
		$this->set_property(self::AUTHORIZATIONS, $auth);
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_default_values(): array
	{
		return [
			self::MAIL_SENDER             => MailServiceConfig::load()->get_default_mail_sender(),
			self::NEWSLETTER_NAME         => '',
			self::DEFAULT_CONTENT         => '',
			self::STREAMS_NUMBER_PER_PAGE => 25,
			self::AUTHORIZATIONS          => ['r1' => 63, 'r0' => 35, 'r-1' => 35]
		];
	}

	/**
	 * Returns the configuration.
	 * @return NewsletterConfig
	 */
	public static function load(): self
	{
		return ConfigManager::load(self::class, 'newsletter', 'config');
	}

	/**
	 * Saves the configuration in the database. Has it become persistent.
	 */
	public static function save(): void
	{
		ConfigManager::save('newsletter', self::load(), 'config');
	}
}
?>
