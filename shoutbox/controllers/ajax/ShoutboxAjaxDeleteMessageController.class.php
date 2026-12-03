<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 4.1 - 2014 12 01
*/

class ShoutboxAjaxDeleteMessageController extends AbstractController
{
	private ?ShoutboxItem $item = null;

	public function execute(HTTPRequestCustom $request): JSONResponse
	{
		$this->get_item($request);

		if ($this->item !== null && $this->check_authorizations())
		{
			$this->delete_message();
			$code = $this->item->get_id();
		}
		else
        {
			$code = -1;
        }

		return new JSONResponse(['code' => $code]);
	}

	private function delete_message(): void
	{
		AppContext::get_session()->csrf_post_protect();

		ShoutboxService::delete($this->item->get_id());

		HooksService::execute_hook_action('delete', 'shoutbox', $this->item->get_properties());
	}

	private function get_item(HTTPRequestCustom $request): ?ShoutboxItem
	{
		$id = $request->get_int('id', 0);

		try
        {
			$this->item = ShoutboxService::get_item($id);
		}
        catch (RowNotFoundException $e) {}
        return null;
	}

	private function check_authorizations(): bool
	{
		return $this->item->is_authorized_to_delete() && !AppContext::get_current_user()->is_readonly();
	}
}
?>
