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

class BbcodeNewsletterMail extends AbstractNewsletterMail
{
	public function __construct()
	{
		parent::__construct();
	}

	public function send_mail(array $subscribers, string $sender, string $subject, string $content): void
	{
		$mail_content = '<html><head><title>' . $subject . '</title></head><body>';
		$mail_content .= $this->parse_content($content). $this->add_unsubscribe_link();
		$mail_content .= '</body></html>';

		parent::send_mail($subscribers, $sender, $subject, $mail_content);
	}

	public function display_mail(string $subject, string $content): string
	{
		return '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">'. $content;
	}

	public function parse_content(string $content): string
	{
		return ContentSecondParser::export_html_text(FormatingHelper::second_parse($content));
	}
}
?>
