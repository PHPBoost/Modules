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

class HTMLNewsletterMail extends AbstractNewsletterMail
{
	public function send_mail(array $subscribers, string $sender, string $subject, string $content): void
	{
		$content = $this->parse_content($content) . $this->add_unsubscribe_link();

		parent::send_mail($subscribers, $sender, $subject, $content);
	}

	public function display_mail(string $subject, string $content): string
	{
		return TextHelper::htmlspecialchars_decode(stripslashes($content));
	}

	public function parse_content(string $content): string
	{
		$content = stripslashes($content);
		$content = $this->clean_html($content);
		return ContentSecondParser::export_html_text($content);
	}

	private function clean_html(string $content): string
	{
		$content = TextHelper::htmlspecialchars($content, ENT_NOQUOTES);
		$content = str_replace(['&amp;', '&lt;', '&gt;'], ['&', '<', '>'], $content);
		return $content;
	}
}
?>
