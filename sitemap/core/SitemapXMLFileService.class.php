<?php
/**
 * This service handles all the operations that can be done on the sitemap.xml file.
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Benoit SAUTEL <ben.popeye@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 05 19
 * @since       PHPBoost 3.0 - 2009 12 22
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

/**
 * @author Benoit Sautel <ben.popeye@phpboost.com>
 */
class SitemapXMLFileService
{
	/**
	 * Generates the sitemap.xml file if needed.
	 */
	public static function generate_if_needed(): void
	{
		if (self::is_xml_file_generation_enabled() && self::is_out_of_date())
		{
			self::generate();
		}
	}

	/**
	 * @return SitemapExportConfig
	 */
	public static function get_export_config(): SitemapExportConfig
	{
		$export_config = new SitemapExportConfig(
			'sitemap/export/sitemap.xml.tpl',
			'sitemap/export/module_map.xml.tpl', 'sitemap/export/sitemap_section.xml.tpl',
			'sitemap/export/sitemap_link.xml.tpl'
		);
		return $export_config;
	}

	/**
	 * Tells whether the sitemap.xml file automatical generation is enabled.
	 * @return bool true if enabled, false otherwise
	 */
	public static function is_xml_file_generation_enabled(): bool
	{
		return SitemapConfig::load()->is_sitemap_xml_generation_enabled();
	}

	private static function is_out_of_date(): bool
	{
		$last_date = SitemapConfig::load()->get_last_generation_date();
		$reference_date = self::get_reference_date();
		return $last_date->is_anterior_to($reference_date);
	}

	private static function get_reference_date(): Date
	{
		$reference_date = new Date();
		$life_time = self::get_life_time();
		$reference_date->set_day($reference_date->get_day() - $life_time);
		return $reference_date;
	}

	public static function get_life_time(): int
	{
		return SitemapConfig::load()->get_sitemap_xml_life_time();
	}

	/**
	 * Generates if possible the file and if errors occur, writes them in the log file
	 * without throwing any exception.
	 */
	public static function generate(): void
	{
		try
		{
			self::try_to_generate();
		}
		catch(IOException $ex)
		{
			$lang = LangLoader::get_all_langs('sitemap');
			ErrorHandler::add_error_in_log($lang['sitemap.warning.xml.authorizations'], __FILE__, __LINE__);
		}
		catch (PHPBoostNotInstalledException $ex)
		{
			$lang = LangLoader::get_all_langs('sitemap');
			ErrorHandler::add_error_in_log($lang['sitemap.warning.xml.authorizations'], __FILE__, __LINE__);
		}
	}

	/**
	 * Tries to generate the sitemap.xml file and throws an exception if it can't be done.
	 * @throws IOException
	 */
	public static function try_to_generate(): void
	{
		DBFactory::load_config();
		$sitemap = SitemapService::get_public_sitemap();
		$export_config = self::get_export_config();

		$file = new File(PATH_TO_ROOT . '/sitemap.xml');

		$file->write($sitemap->export($export_config)->render());

		self::update_last_generation_date();
	}

	private static function update_last_generation_date(): void
	{
		$sitemap_config = SitemapConfig::load();
		$sitemap_config->set_last_generation_date(new Date());
		SitemapConfig::save();
	}
}
?>
