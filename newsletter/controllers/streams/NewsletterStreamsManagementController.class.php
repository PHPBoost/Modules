<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 01
 * @since       PHPBoost 4.0 - 2014 05 21
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class NewsletterStreamsManagementController extends AbstractCategoriesManagementController
{
	protected static function get_categories_manager(): CategoriesManager
	{
		return NewsletterService::get_streams_manager();
	}

	protected function get_display_category_url(Category $category): Url
	{
		/** @var NewsletterStream $stream */
		$stream = $category;
		return NewsletterUrlBuilder::archives($stream->get_id(), $stream->get_rewrited_name());
	}

	protected function get_edit_category_url(Category $category): Url
	{
		/** @var NewsletterStream $stream */
		$stream = $category;
		return NewsletterUrlBuilder::edit_stream($stream->get_id());
	}

	protected function get_delete_category_url(Category $category): Url
	{
		/** @var NewsletterStream $stream */
		$stream = $category;
		return NewsletterUrlBuilder::delete_stream($stream->get_id());
	}

	protected function get_categories_management_url(): Url
	{
		return NewsletterUrlBuilder::manage_streams();
	}

	protected function get_module_home_page_url(): Url
	{
		return NewsletterUrlBuilder::home();
	}

	protected function get_module_home_page_title(): string
	{
		return LangLoader::get_message('newsletter.module.title', 'common', 'newsletter');
	}

	protected function get_title(): string
	{
		return LangLoader::get_message('newsletter.streams.management', 'common', 'newsletter');
	}

	protected function get_delete_confirmation_message(): string
	{
		return LangLoader::get_message('newsletter.stream.delete.confirmation', 'common', 'newsletter');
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
