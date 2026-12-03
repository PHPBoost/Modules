<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Benoit SAUTEL <ben.popeye@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 12 03
 * @since       PHPBoost 3.0 - 2009 12 08
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class ViewXMLSitemapController extends ModuleController
{
	public function execute(HTTPRequestCustom $request): SiteNodisplayResponse
	{
		$sitemap = SitemapService::get_public_sitemap();
		AppContext::get_response()->set_header('content-type', 'text/xml');
		return new SiteNodisplayResponse($sitemap->export(SitemapXMLFileService::get_export_config()));
	}
}
?>
