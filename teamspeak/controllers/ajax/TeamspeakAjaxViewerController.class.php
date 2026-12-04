<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 4.1 - 2014 09 26
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class TeamspeakAjaxViewerController extends AbstractController
{
	private array $lang;
	private Template $view;

	public function execute(HTTPRequestCustom $request): SiteNodisplayResponse
	{
		$this->build_view();
		return new SiteNodisplayResponse($this->view);
	}

	private function build_view(): void
	{
		$this->lang = LangLoader::get_all_langs('teamspeak');
		$this->view = TeamspeakCache::load()->get_view();
		$this->view->add_lang($this->lang);
	}

	public static function get_view(): Template
	{
		$object = new self();
		$object->build_view();
		return $object->view;
	}
}
?>
