<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Kevin MASSY <reidlos@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 3.0 - 2011 09 19
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class NewsletterUrlBuilder
{
	private static string $dispatcher = '/newsletter';

	public static function configuration(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/admin/config/');
	}

	public static function add_newsletter(string $type = ''): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/add/' . $type);
	}

	public static function manage_streams(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/streams/');
	}

	public static function add_stream(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/stream/add/');
	}

	public static function edit_stream(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/stream/' . $id .'/edit/');
	}

	public static function delete_stream(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/stream/' . $id .'/delete/');
	}

	public static function subscribers(int $id_stream = 0, string $rewrited_name = ''): Url
	{
		$stream = $id_stream > 0 ? $id_stream . '-' . $rewrited_name . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/subscribers/' . $stream);
	}

	public static function subscribe(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/subscribe/');
	}

	public static function unsubscribe(): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/unsubscribe/');
	}

	public static function edit_subscriber(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/subscriber/' . $id . '/edit/');
	}

	public static function delete_subscriber(int $id, ?int $stream_id = null): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/subscriber/' . $id . '/delete/' . (!empty($stream_id) ? $stream_id : ''));
	}

	public static function archives(int $id_stream = 0, string $rewrited_name = ''): Url
	{
		$stream = $id_stream > 0 ? $id_stream . '-' . $rewrited_name . '/' : '';
		return DispatchManager::get_url(self::$dispatcher, '/archives/' . $stream);
	}

	public static function archive(int $id): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/archive/' . $id);
	}

	public static function delete_archive(int $id, int $id_stream): Url
	{
		return DispatchManager::get_url(self::$dispatcher, '/delete/' . $id . '/' . $id_stream . '/?token=' . AppContext::get_session()->get_token());
	}

	public static function home(int|string $page = 1): Url
	{
		$page = $page !== 1 ? $page . '/': '';
		return DispatchManager::get_url(self::$dispatcher, '/' . $page);
	}
}
?>
