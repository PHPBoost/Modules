<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      xela <xela@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 11
 * @since       PHPBoost 6.0 - 2020 05 14
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class PollManager extends ItemsManager
{
	public function delete(mixed $item): void
	{
		$item->unset_item_in_mini_module_map();
		parent::delete($item);
	}

	public function update_votes(array $vote, int $current_votes_number, int $item_id): void
	{
		self::$db_querier->update(
			self::$items_table,
			[
				'votes'        => TextHelper::serialize($vote),
				'votes_number' => $current_votes_number + 1
			],
			'WHERE id=:id',
			['id' => $item_id]
		);
	}

	public function reset_votes_number(int $item_id): void
	{
		self::$db_querier->update(self::$items_table, ['votes_number' => 0], 'WHERE id=:id', ['id' => $item_id]);
	}

	public function insert_voter(int $item_id): void
	{
		$properties = [
			'poll_id'        => $item_id,
			'voter_user_id'  => AppContext::get_current_user()->get_id(),
			'voter_ip'       => AppContext::get_request()->get_ip_address() ? AppContext::get_request()->get_ip_address() : '0.0.0.0',
			'vote_timestamp' => time()
		];
		self::$db_querier->insert(PREFIX . 'poll_voters', $properties);
	}

	// evolution
	public function get_voter(int $item_id, int $voter_user_id): mixed
	{
		return self::$db_querier->select_single_row(
			PREFIX . 'poll_voters',
			['id', 'poll_id', 'voter_user_id', 'voter_ip', 'vote_timestamp'],
			'WHERE poll_id =:poll_id AND voter_user_id =:voter_user_id',
			['poll_id' => $item_id, 'voter_user_id' => $voter_user_id]
        );
	}

	public function get_voters(int $item_id): array
	{
		$result = self::$db_querier->select('
            SELECT id, poll_id, voter_user_id, voter_ip, vote_timestamp
			FROM ' . PREFIX . 'poll_voters
			WHERE poll_id =:poll_id', [
                'poll_id' => $item_id
            ]
		);

		$id = [];
		$voter_user_id = [];
		$voter_ip = [];
		$vote_timestamp = [];

		while ($row = $result->fetch())
		{
			$id[] = $row['id'];
			$voter_user_id[] = $row['voter_user_id'];
			$voter_ip[] = $row['voter_ip'];
			$vote_timestamp[] = $row['vote_timestamp'];
		}
		$result->dispose();

		$voters['id'] = $id;
		$voters['voter_user_id'] = $voter_user_id;
		$voters['voter_ip'] = $voter_ip;
		$voters['vote_timestamp'] = $vote_timestamp;

		return $voters;
	}

	public function delete_voters(int $item_id): void
	{
		self::$db_querier->delete(PREFIX . 'poll_voters', 'WHERE poll_id =:poll_id', ['poll_id' => $item_id]);
	}

	public function user_has_voted(int $voter_user_id, int $item_id): bool
	{
		$request = AppContext::get_request();

		if ($voter_user_id == -1)
		{
			return $this->check_user_by_cookie($request, $item_id) || $this->check_user_by_ip($request, $voter_user_id, $item_id);
		}
		else
		{
			$check_member_by_id = self::$db_querier->count(
				PREFIX . 'poll_voters',
				'WHERE voter_user_id > 0 AND voter_user_id =:voter_user_id AND poll_id =:poll_id',
				['voter_user_id' => $voter_user_id, 'poll_id' => $item_id]) > 0;

			return $check_member_by_id || $this->check_user_by_cookie($request, $item_id) || $this->check_user_by_ip($request, $voter_user_id, $item_id);
		}
	}

		public function check_user_by_ip(HTTPRequestCustom $request, int $voter_user_id, int $item_id): bool
		{
			if ($voter_user_id == -1)
			{
				return self::$db_querier->count(
					PREFIX . 'poll_voters',
					'WHERE voter_user_id < 0 AND voter_ip =:voter_ip AND poll_id =:poll_id',
					[ 'voter_ip' => $request->get_ip_address(), 'poll_id' => $item_id]) > 0;
			}
			else
			{
				return self::$db_querier->count(
					PREFIX . 'poll_voters',
					'WHERE voter_user_id > 0 AND voter_ip =:voter_ip AND poll_id =:poll_id',
					[ 'voter_ip' => $request->get_ip_address(), 'poll_id' => $item_id]) > 0;
			}
        }

	public function check_user_by_cookie(HTTPRequestCustom $request, int $item_id): bool
	{
		$cookie_name = self::$module->get_configuration()->get_configuration_parameters()->get_cookie_name();
		if ($request->has_cookieparameter($cookie_name))
		{
			$array_cookie = explode('/', $request->get_cookie($cookie_name));
			return in_array($item_id, $array_cookie);
		}
		else
        {
			return false;
        }
	}

	public function set_cookie(int $item_id): void
	{
		$request = AppContext::get_request();
		$config = self::$module->get_configuration()->get_configuration_parameters();
		$cookie_name = $config->get_cookie_name();
		$array_cookie = $request->has_cookieparameter($cookie_name) ? explode('/', $request->get_cookie($cookie_name)) : [];
		$array_cookie[] = $item_id;
		$value_cookie = implode('/', array_unique($array_cookie, SORT_NUMERIC));

		AppContext::get_response()->set_cookie(new HTTPCookie($cookie_name, $value_cookie, time() + $config->get_cookie_lenght_in_seconds()));
	}
}
?>
