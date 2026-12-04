<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 04
 * @since       PHPBoost 4.1 - 2014 08 27
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class TeamspeakCache implements CacheData
{
	private ?Template $view = null;
	private int $last_update = 0;

	public function synchronize(): void
    {
		$now = new Date();

		$this->view = new FileTemplate('modules/teamspeak/TeamspeakAjaxViewerController.tpl');

		/* load framework library */
		require_once(PATH_TO_ROOT . '/modules/teamspeak/core/lib/teamspeak3/teamspeak3.php');

		$config = TeamspeakConfig::load();

		try
		{
			/* connect to server, authenticate and get TeamSpeak3_Node_Server object by URI */
			$ts3 = TeamSpeak3::factory('serverquery://' . $config->get_user() . ':' . $config->get_pass() . '@' . $config->get_ip() . ':' . $config->get_query() . '/?server_port=' . $config->get_voice() . '&clients_before_channels=1#no_query_clients');

			if (!($ts3 instanceof TeamSpeak3_Node_Server))
			{
				throw new UnexpectedValueException('Expected a TeamSpeak server node.');
			}

			$number_clients = $ts3->clientCount();

			$viewer_pictures = new Url(PATH_TO_ROOT . '/modules/teamspeak/templates/images/viewer/'); /* Specific Flags used by teamspeak */
			$flags_pictures = new Url(PATH_TO_ROOT . '/images/stats/countries/'); /* Flags used for PHPBoost stats */

			/* display viewer for selected TeamSpeak3_Node_Server */
			$viewer = $ts3->getViewer(new TeamSpeak3_Viewer_Html($viewer_pictures->rel(), $flags_pictures->rel()));

			$this->view->put_all([
				'C_NUMBER_CLIENTS_DISPLAYED' => $config->is_clients_number_displayed(),
				'C_SEVERAL_CLIENTS'          => $number_clients > 1,
				'VIEWER'         => $viewer,
				'NUMBER_CLIENTS' => $number_clients
			]);
		}
		catch(Exception $e)
		{
			$this->view->put_all([
				'C_ERROR'       => true,
				'ERROR_CODE'    => dechex($e->getCode()),
				'ERROR_MESSAGE' => TextHelper::htmlspecialchars($e->getMessage())
			]);
		}

		$this->last_update = $now->get_timestamp();
	}

	public function get_view(): Template
	{
		$now = new Date();

		if ($now->get_timestamp() > $this->last_update + (TeamspeakConfig::load()->get_refresh_delay() * 60))
        {
			self::invalidate();
        }

		return $this->view;
	}

	/**
	 * Loads and returns the teamspeak viewer cached data.
	 * @return TeamspeakCache The cached data
	 */
	public static function load(): self
	{
		return CacheManager::load(self::class, 'teamspeak', 'viewer');
	}

	/**
	 * Invalidates the teamspeak cached data.
	 */
	public static function invalidate(): void
	{
		CacheManager::invalidate('teamspeak', 'viewer');
	}
}
?>
