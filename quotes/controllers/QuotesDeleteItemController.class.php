<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 16
 * @since       PHPBoost 5.0 - 2016 02 18
 * @author      mipel <mipel@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class QuotesDeleteItemController extends ModuleController
{
	private ?QuotesItem $item = null;

	public function execute(HTTPRequestCustom $request): mixed
	{
		AppContext::get_session()->csrf_get_protect();

		$this->get_item($request);

		$this->check_authorizations();

		QuotesService::delete($this->item->get_id());

		QuotesService::clear_cache();
		HooksService::execute_hook_action('delete', self::$module_id, $this->item->get_properties());

		AppContext::get_response()->redirect(($request->get_url_referrer() ? $request->get_url_referrer() : QuotesUrlBuilder::home()), StringVars::replace_vars(LangLoader::get_message('quotes.message.success.delete', 'common', 'quotes'), ['writer' => $this->item->get_writer()]));
        return null;
	}

	private function get_item(HTTPRequestCustom $request): ?QuotesItem
	{
		$id = $request->get_getint('id', 0);

		try
        {
			$this->item = QuotesService::get_item($id);
		}
        catch (RowNotFoundException $e)
        {
			$error_controller = PHPBoostErrors::unexisting_page();
			DispatchManager::redirect($error_controller);
		}
        return null;
	}

	private function check_authorizations(): void
	{
		if (!$this->item->is_authorized_to_delete())
		{
			$error_controller = PHPBoostErrors::user_not_authorized();
			DispatchManager::redirect($error_controller);
		}
		if (AppContext::get_current_user()->is_readonly())
		{
			$error_controller = PHPBoostErrors::user_in_read_only();
			DispatchManager::redirect($error_controller);
		}
	}
}
?>
