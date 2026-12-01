<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      xela <xela@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 6.0 - 2021 01 08
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class PollVotesResultService
{
	public static function display(PollItem $item): ?FileTemplate
	{
		if (PollAuthorizationsService::check_authorizations()->display_votes_result())
		{
			$tpl = new FileTemplate('poll/PollVotesResult.tpl');
			$tpl->add_lang(LangLoader::get_all_langs('poll'));

			$tpl->put_all([
				'C_HAS_VOTES' => $item->has_votes(),
				'TOTAL_VOTES_NUMBER' => $item->get_votes_number()
			]);

			if ($item->has_votes())
			{
				foreach ($item->get_votes() as $answer => $votes_number)
				{
					$percentage = round($votes_number * 100 / $item->get_votes_number(), 0);
					$tpl->assign_block_vars('votes_result', [
						'ANSWER' 	   => $answer,
						'VOTES_NUMBER' => $votes_number,
						'PERCENTAGE'   => $percentage
					]);
				}
			}

			return $tpl;
		}
        return null;
	}
}
?>
