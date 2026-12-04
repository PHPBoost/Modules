<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 6.0 - 2021 08 22
*/

class SpotsVisitItemController extends AbstractController
{
	private ?SpotsItem $item = null;

	public function execute(HTTPRequestCustom $request): mixed
	{
		$id = $request->get_getint('id', 0);

		if (!empty($id))
		{
			try
            {
				$this->item = SpotsService::get_item($id);
			}
            catch (RowNotFoundException $e)
            {
				$error_controller = PHPBoostErrors::unexisting_page();
				DispatchManager::redirect($error_controller);
			}
		}

		if ($this->item !== null && !CategoriesAuthorizationsService::check_authorizations($this->item->get_id_category())->read())
		{
			$error_controller = PHPBoostErrors::user_not_authorized();
			DispatchManager::redirect($error_controller);
		}
		elseif ($this->item !== null && $this->item->is_published())
		{
			$this->item->set_visits_number($this->item->get_visits_number() + 1);
			SpotsService::update_visits_number($this->item);

			AppContext::get_response()->redirect($this->item->get_website_url()->absolute());
		}
		else
		{
			$error_controller = PHPBoostErrors::unexisting_page();
			DispatchManager::redirect($error_controller);
		}
        return null;
	}
}
?>
