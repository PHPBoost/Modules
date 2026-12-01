<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      xela <xela@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 6.0 - 2020 05 14
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
*/

class AjaxPollMiniController extends AbstractController
{
	const MODULE_ID    = 'poll';
	const FORM_HTML_ID = self::MODULE_ID . '_vote_form';

	protected HTTPRequestCustom $request;
	protected PollItem $item;
	protected string $answers_type;
	protected array $answers_list;
	protected array $vote = [];

	public function execute(HTTPRequestCustom $request): JSONResponse
	{
		$this->init($request);
		$data = $this->request->get_string('sendFormData', '');
		$previous_item_id = $this->request->get_int('sendNavData_previous', '');
		$next_item_id = $this->request->get_int('sendNavData_next', '');

		$json_response = [];

		if (!empty($previous_item_id) || !empty($next_item_id))
		{
			$json_response = [
				'validated' => 0,
				'message'   => '',
				'html'      => $this->set_view($this->get_pollminimenu(), !empty($previous_item_id) ? $previous_item_id : $next_item_id)
			];
		}
		else
		{
			$this->item = ItemsService::get_items_manager('poll')->get_item($this->get_sended_item_id());
			$this->answers_type = $this->item->get_answers_type();
			$this->answers_list = $this->item->get_answers_list();

			if ($this->item->user_is_empowered_to_vote())
			{
				if ($this->form_has_been_submited() && $this->form_is_validated())
				{
					$this->save_vote();

					$json_response = [
						'validated' => 1,
						'message'   => LangLoader::get_message('poll.vote.saved', 'common', 'poll'),
						'html'      => $this->set_view($this->get_pollminimenu(), '', ['poll.vote.saved' => MessageHelper::SUCCESS])
					];

				}
				elseif ($this->form_has_been_submited() && !$this->form_is_validated())
				{
					$json_response = [
						'validated' => 0,
						'message'   => LangLoader::get_message('poll.mini.have.to.choose', 'common', 'poll'),
						'html'      => $this->set_view($this->get_pollminimenu(), $this->get_sended_item_id(), ['poll.mini.have.to.choose' => MessageHelper::NOTICE])
					];
				}
				elseif (!$this->form_has_been_submited() && !$this->form_is_validated())
				{
					$json_response = [
						'validated' => 0,
						'message'   => LangLoader::get_message('poll.mini.form.error', 'common', 'poll'),
						'html' 	    => $this->set_view($this->get_pollminimenu(), $this->get_sended_item_id(), ['poll.mini.form.error' => MessageHelper::WARNING])
					];
				}
			}
		}

		return new JSONResponse($json_response);
	}

	protected function init(HTTPRequestCustom $request)
	{
		$this->request = $request;
	}

	private function save_vote(): void
	{
		if ($this->answers_type == 1)
		{
			$this->vote[] = $this->get_sended_single_vote();
		}
		elseif ($this->answers_type == 2)
		{
			$this->vote = $this->get_sended_multiple_vote();
		}

		$items_manager = new PollManager();
		$items_manager->update_votes($this->retrieve_vote(), $this->item->get_votes_number(), $this->item->get_id());
		$items_manager->insert_voter($this->item->get_id());
		$items_manager->set_cookie($this->item->get_id());
		PollMiniMenuCache::invalidate();
	}

	//Si pas encore de vote, retourne un tableau avec pour clés les réponses et pour valeurs 0
	private function init_vote(): array
	{
		if (!$this->item->has_votes())
		{
			return array_fill_keys($this->answers_list, 0);
		}
		else
		{
			return $this->item->get_votes();
		}
	}

	private function retrieve_vote(): array
	{
		$result_vote = $this->init_vote();
		foreach ($this->vote as $answer)
		{
			if (isset($result_vote[$answer]))
			{
				$result_vote[$answer]++;
			}
		}
		return $result_vote;
	}

	protected function get_sended_data(): array
	{
		parse_str($this->request->get_string('sendFormData', ''), $parse);
		return $parse;
	}

	protected function get_sended_item_id(): int
	{
		//TODO : Verif de lid à faire
		return (int)$this->get_sended_data()[self::FORM_HTML_ID . '_item_id'];
	}

	protected function form_has_been_submited(): bool
	{
		return $this->get_sended_data()[self::FORM_HTML_ID . '_submit'] == 'on';
	}

	protected function form_is_validated(): bool
	{
		if ($this->answers_type == 1)
		{
			return !empty($this->get_sended_data()[self::FORM_HTML_ID . '_single_vote']);
		}
		elseif ($this->answers_type == 2)
		{
			$count_answers_list = count($this->answers_list);
			$multiple_int_vote = [];

			for ($i=1; $i<=$count_answers_list; $i++)
			{
				if ( isset($this->get_sended_data()[self::FORM_HTML_ID . '_multiple_vote_' . $i]) && $this->get_sended_data()[self::FORM_HTML_ID . '_multiple_vote_' . $i] == 'on' )
				{
					$multiple_int_vote[] = $i;
				}
			}

			return !empty($multiple_int_vote);
		}
		else
		{
			return false;
		}
	}

	protected function get_sended_single_vote(): array
	{
		$single_vote = $this->get_sended_data()[self::FORM_HTML_ID . '_single_vote'];
		return $this->answers_list[$single_vote-1];
	}

	protected function get_sended_multiple_vote(): array
	{
		$count_answers_list = count($this->answers_list);

		$multiple_int_vote = [];
		for ($i=1; $i<=$count_answers_list; $i++)
		{
			if ( isset($this->get_sended_data()[self::FORM_HTML_ID . '_multiple_vote_' . $i]) && $this->get_sended_data()[self::FORM_HTML_ID . '_multiple_vote_' . $i] == 'on' )
			{
				$multiple_int_vote[] = $i;
			}
		}

		$multiple_vote = [];
		foreach ($multiple_int_vote as $int_vote)
		{
			$multiple_vote[] = $this->answers_list[$int_vote-1];
		}

		return $multiple_vote;
	}

	protected function set_view(PollModuleMiniMenu $moduleminimenu, int $item_id, array $msg_return = []): string
	{
		return $moduleminimenu->get_menu_content((int)$item_id, $msg_return);
	}

	protected function get_pollminimenu(): PollModuleMiniMenu
	{
		return new PollModuleMiniMenu();
	}
}
?>
