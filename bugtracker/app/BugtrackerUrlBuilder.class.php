<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 07
 * @since       PHPBoost 3.0 - 2012 10 20
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class BugtrackerUrlBuilder
{
	const DEFAULT_SORT_FIELD = 'date';
	const DEFAULT_SORT_MODE  = 'desc';

	private static string $dispatcher = '/bugtracker';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config');
	}

	public static function authorizations(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/authorizations');
	}

	public static function delete_parameter(string $parameter, int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/delete/' . $parameter . '/' . $id);
	}

	public static function delete_default_parameter(string $parameter): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/delete/default/' . $parameter . '/?token=' . AppContext::get_session()->get_token());
	}

	public static function home(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/');
	}

	public static function detail(string $param = ''): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/detail/' . $param);
	}

	public static function detail_comments(string $param = ''): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/detail/' . $param, true);
	}

	public static function add(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/add/');
	}

	public static function edit(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/edit/');
	}

	public static function history(int $id, int|string $page = 1): Url
	{
		$page = $page !== 1 ? $page . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/history/' . $id . '/' . $page);
	}

	public static function roadmap(int $version = 0, ?string $version_name = null, ?string $status = null, string $sort_field = '', string $sort_mode = '', int|string $page = 1): Url
	{
		$version = $version !== 0 ? $version . '-' : '';
		$version_name = $version_name !== null ? $version_name . '/' : '';
		$status = $status !== null ? $status . '/' : '';
		$sort_field = $sort_field !== '' ? $sort_field . '/' : '';
		$sort_mode = $sort_mode !== '' ? $sort_mode . '/' : '';
		$page = $page !== 1 ? $page . '/': '';
		return DispatchManager::get_url(self::$dispatcher, '/roadmap/' . $version . $version_name . $status . $sort_field . $sort_mode . $page);
	}

	public static function stats(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/stats/');
	}

	public static function delete(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/' . $id . '/delete/?token=' . AppContext::get_session()->get_token());
	}

	public static function add_filter(int|string $page = 1, ?string $filter = null, int|string $filter_id = 0): Url
	{
		$page = $page !== 1 ? $page . '/' : '';
		$filter = $filter !== null ? $filter . '/' : '';
		$filter_id = $filter !== null && $filter_id !== 0 ? $filter_id . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/add_filter/' . $page . $filter . $filter_id);
	}

	public static function delete_filter(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/delete_filter/');
	}

	public static function change_status(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/change_status/' . $id);
	}

	public static function check_status_changed(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/check_status_changed/');
	}

    public static function unsolved(string $sort_field = self::DEFAULT_SORT_FIELD, string $sort_mode = self::DEFAULT_SORT_MODE, int|string $page = 1, ?string $filter = null, int|string $filter_id = 0): Url
	{
		$sort_field = $sort_field !== '' ? $sort_field . '/' : '';
		$sort_mode = $sort_mode !== '' ? $sort_mode . '/' : '';
		$page = $page !== 1 ? $page . '/' : '';
		$filter = $filter !== null ? $filter . '/' : '';
		$filter_id = $filter !== null && $filter_id !== 0 ? $filter_id : '';
		return DispatchManager::get_url(self::$dispatcher, '/unsolved/' . $sort_field . $sort_mode . $page . $filter . $filter_id);
	}

    public static function solved(string $sort_field = self::DEFAULT_SORT_FIELD, string $sort_mode = self::DEFAULT_SORT_MODE, int|string $page = 1, ?string $filter = null, int|string $filter_id = 0): Url
	{
		$sort_field = $sort_field !== '' ? $sort_field . '/' : '';
		$sort_mode = $sort_mode !== '' ? $sort_mode . '/' : '';
		$page = $page !== 1 ? $page . '/' : '';
		$filter = $filter !== null ? $filter . '/' : '';
		$filter_id = $filter !== null && $filter_id !== 0 ? $filter_id : '';
		return DispatchManager::get_url(self::$dispatcher, '/solved/' . $sort_field . $sort_mode . $page . $filter . $filter_id);
	}
}
?>
