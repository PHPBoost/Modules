<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 3.0 - 2012 08 25
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class HomeCustomHomePageExtensionPoint implements HomePageExtensionPoint
{
	private Template $tpl;
	private array $lang;

	public function get_home_page(): DefaultHomePage
	{
		return new DefaultHomePage($this->get_title(), $this->get_view());
	}

	private function get_title(): string
	{
		return LangLoader::get_message('homecustom.module.title', 'common', 'HomeCustom');
	}

	private function get_view(): Template
	{
		$this->lang = LangLoader::get_all_langs('HomeCustom');
		$this->tpl = new FileTemplate('HomeCustom/home.tpl');
		$this->tpl->add_lang($this->lang);

		return $this->tpl;
	}
}
?>
