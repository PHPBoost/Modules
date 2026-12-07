<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 07
 * @since       PHPBoost 4.0 - 2013 08 27
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class BirthdayModuleMiniMenu extends ModuleMiniMenu
{
	public function get_default_block(): int
	{
		return self::BLOCK_POSITION__LEFT;
	}

    public function get_menu_id(): string
    {
        return 'birthday-mini-module';
    }

    public function get_menu_title(): string
    {
        return LangLoader::get_message('birthday.happy.birthday', 'common', 'birthday');
    }

	public function get_formated_title(): string
	{
		return LangLoader::get_message('birthday.module.title', 'common', 'birthday');
	}

    public function is_displayed(): bool
    {
		$user_born_field = ExtendedFieldsCache::load()->get_extended_field_by_field_name('user_born');

		return AppContext::get_current_user()->is_admin() || (
			BirthdayAuthorizationsService::check_authorizations()->read()
			&& !empty($user_born_field['display'])
		);
    }

	public function get_menu_content(): string
	{
		$user_born_field = ExtendedFieldsCache::load()->get_extended_field_by_field_name('user_born');
		$lang = LangLoader::get_all_langs('birthday');

		$view = new FileTemplate('birthday/BirthdayModuleMiniMenu.tpl');
		$view->add_lang($lang);
		MenuService::assign_positions_conditions($view, $this->get_block());
		Menu::assign_common_template_variables($view);
		$config = BirthdayConfig::load();

		$cache = BirthdayCache::load();
		$users_birthday = $cache->get_users_birthday();
		$upcoming_birthdays = $cache->get_upcoming_birthdays();

		if (count($users_birthday) > 0)
		{
			foreach ($users_birthday as $user)
			{
				$user_group_color = User::get_group_color($user['user_groups'], $user['level']);

				$view->assign_block_vars('birthday', [
					'C_USER_GROUP_COLOR' => !empty($user_group_color),

					'LOGIN'            => $user['display_name'],
					'USER_LEVEL_CLASS' => UserService::get_level_class($user['level']),
					'USER_GROUP_COLOR' => $user_group_color,
					'AGE'              => $user['age'],

					'U_USER_PROFILE' => UserUrlBuilder::profile($user['user_id'])->absolute()
				]);
			}
		}

		if (count($upcoming_birthdays) > 0)
		{
			foreach ($upcoming_birthdays as $user)
			{
				$user_group_color = User::get_group_color($user['user_groups'], $user['level']);

				$view->assign_block_vars(
                    'upcoming_birthdays',
                    [
                        'C_USER_GROUP_COLOR' => !empty($user_group_color),

                        'LOGIN'            => $user['display_name'],
                        'USER_LEVEL_CLASS' => UserService::get_level_class($user['level']),
                        'USER_GROUP_COLOR' => $user_group_color,
                        'BIRTHDATE'        => Date::to_format($user['user_born'], Date::FORMAT_DAY_MONTH),
                        'AGE'              => $user['age'],

                        'U_USER_PROFILE' => UserUrlBuilder::profile($user['user_id'])->absolute()
                    ]
                );
			}
		}

		$view->put_all([
			'C_BIRTHDAY_ENABLED'    => BirthdayAuthorizationsService::check_authorizations()->read() && !empty($user_born_field) && $user_born_field['display'],
			'C_HAS_BIRTHDAY'        => count($users_birthday),
			'C_COMING_NEXT'         => $config->get_coming_next() > 1,
			'C_UPCOMING_BIRTHDAYS'  => count($upcoming_birthdays) > 0,
			'C_DISPLAY_MEMBERS_AGE' => BirthdayConfig::load()->is_members_age_displayed(),

			'UPCOMING_BIRTHDAYS_NB' => count($upcoming_birthdays),
			'L_COMING_NEXT'         => $config->get_coming_next() > 1 ? StringVars::replace_vars($lang['birthday.next.days'], ['coming_next' => $config->get_coming_next()]) : $lang['date.tomorrow']
		]);

		return $view->render();
	}
}
?>
