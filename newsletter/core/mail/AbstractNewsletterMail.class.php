<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 3.0 - 2011 02 01
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

abstract class AbstractNewsletterMail implements NewsletterMailType
{
	private array $lang;

	public function __construct()
	{
		$this->lang = LangLoader::get_all_langs('newsletter');
	}

	/**
	 * {@inheritdoc}
	 */
	public function send_mail(array $subscribers, string $sender, string $subject, string $content): void
	{
		foreach ($subscribers as $properties)
		{
			$mail_subscriber = !empty($properties['mail']) ? $properties['mail'] : NewsletterDAO::get_mail_for_member($properties['user_id']);

			if (!empty($mail_subscriber))
			{
				$mail = new Mail();
				$mail->set_sender($sender);
				$mail->set_subject($subject);
				$mail->set_content(StringVars::replace_vars($content, ['user_display_name' => $properties['display_name']]));

				$mail->add_recipient($mail_subscriber);

				//TODO gestion des erreurs
				AppContext::get_mail_service()->try_to_send($mail);
			}
		}
	}

	public function parse_content(string $content): mixed
    {
        return null;
    }

	public function display_mail(string $subject, string $content): string
	{
		return $content;
	}

	public function add_unsubscribe_link(): string
	{
		return '<br /><br /><a href="' . NewsletterUrlBuilder::unsubscribe()->absolute() . '">' . $this->lang['newsletter.unsubscribe.item'] . '</a><br /><br />';
	}
}
?>
