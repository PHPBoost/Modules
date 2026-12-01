<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 4.0 - 2014 05 21
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class NewsletterDeleteStreamController extends AbstractDeleteCategoryController
{
	protected function get_id_category(): int
	{
		return AppContext::get_request()->get_getint('id', 0);
	}

	protected static function get_categories_manager(): CategoriesManager
	{
		return NewsletterService::get_streams_manager();
	}

	protected function get_categories_management_url(): Url
	{
		return NewsletterUrlBuilder::manage_streams();
	}

	protected function get_delete_category_url(Category $category): Url
	{
		/** @var NewsletterStream $stream */
		$stream = $category;
		return NewsletterUrlBuilder::delete_stream($stream->get_id());
	}

	protected function get_module_home_page_url(): Url
	{
		return NewsletterUrlBuilder::home();
	}

	protected function get_module_home_page_title(): string
	{
		return LangLoader::get_message('newsletter.module.title', 'common', 'newsletter');
	}

	protected function get_categories_management_title(): string
	{
		return LangLoader::get_message('newsletter.streams.management', 'common', 'newsletter');
	}

	protected function get_title(): string
	{
		return LangLoader::get_message('newsletter.stream.delete', 'common', 'newsletter');
	}

	protected function get_description(): string
	{
		return LangLoader::get_message('newsletter.stream.delete.clue', 'common', 'newsletter');
	}

	protected function get_success_message(): string
	{
		return LangLoader::get_message('newsletter.stream.success.delete', 'common', 'newsletter');
	}

	protected function check_authorizations(): void
	{
		if (!NewsletterAuthorizationsService::default_authorizations()->manage_streams())
		{
			$error_controller = PHPBoostErrors::user_not_authorized();
			DispatchManager::redirect($error_controller);
		}
	}
}
?>
