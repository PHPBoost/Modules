<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 29
 * @since       PHPBoost 3.0 - 2010 08 09
* @author      Sebastien LARTIGUE <babsolune@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
*/

class ForumRanksCache implements CacheData
{
	private array $ranks = [];

	public function synchronize(): void
    {
		$this->ranks = [];

		$result = PersistenceContext::get_querier()->select_rows(PREFIX . 'forum_ranks', ['id', 'name', 'msg', 'icon', 'special'], 'ORDER BY msg ASC');
		while ($row = $result->fetch())
		{
			$this->ranks[$row['msg']] = [
				'id'      => $row['id'],
				'name'    => $row['name'],
				'icon'    => $row['icon'],
				'special' => $row['special']
			];
		}
		$result->dispose();
	}

	public function get_ranks(): array
	{
		return $this->ranks;
	}

	public function get_rank(int $msg_nbr): string
	{
		return $this->ranks[$msg_nbr];
	}

	/**
	 * Loads and returns the ranks cached data.
	 * @return ForumRanksCache The cached data
	 */
	public static function load(): ForumRanksCache
	{
		return CacheManager::load(self::class, 'forum', 'ranks');
	}

	/**
	 * Invalidates the current ranks cached data.
	 */
	public static function invalidate(): void
	{
		CacheManager::invalidate('forum', 'ranks');
	}
}
?>
