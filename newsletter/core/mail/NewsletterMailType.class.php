<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 3.0 - 2011 02 01
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

interface NewsletterMailType
{
	public function send_mail(array $subscribers, string $sender, string $subject, string $content): void;

	public function display_mail(string $subject, string $content): mixed;

	public function parse_content(string $content): mixed;
}
?>
