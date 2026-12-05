<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 05
 * @since       PHPBoost 4.1 - 2014 08 21
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Mipel <mipel@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class WebDeleteItemController extends ModuleController
{
	public function execute(HTTPRequestCustom $request): mixed
	{
		AppContext::get_session()->csrf_get_protect();

		$item = $this->get_item($request);

		if (!$item->is_authorized_to_delete() || AppContext::get_current_user()->is_readonly())
		{
			$error_controller = PHPBoostErrors::user_not_authorized();
			DispatchManager::redirect($error_controller);
		}

		WebService::delete($item->get_id());

		if (!CategoriesAuthorizationsService::check_authorizations()->write() && CategoriesAuthorizationsService::check_authorizations()->contribution())
        {
			ContributionService::generate_cache();
        }

		WebService::clear_cache();
		HooksService::execute_hook_action('delete', self::$module_id, $item->get_properties());

		AppContext::get_response()->redirect(($request->get_url_referrer() && !TextHelper::strstr($request->get_url_referrer(), WebUrlBuilder::display($item->get_category()->get_id(), $item->get_category()->get_rewrited_name(), $item->get_id(), $item->get_rewrited_title())->rel()) ? $request->get_url_referrer() : WebUrlBuilder::home()), StringVars::replace_vars(LangLoader::get_message('web.message.success.delete', 'common', 'web'), ['title' => $item->get_title()]));
        return null;
	}

	private function get_item(HTTPRequestCustom $request): ?WebItem
	{
		$id = $request->get_getint('id', 0);

		if (!empty($id))
		{
			try
            {
				return WebService::get_item($id);
			}
            catch (RowNotFoundException $e)
            {
				$error_controller = PHPBoostErrors::unexisting_page();
				DispatchManager::redirect($error_controller);
			}
		}
        return null;
	}
}
?>
